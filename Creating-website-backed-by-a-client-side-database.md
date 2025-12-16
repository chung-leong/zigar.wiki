In this exercise, we're going to create a website backed by a client-side SQL database. The 
browser is going to download the database file and run queries against it. For this purpose, 
we're using [SQlite](https://sqlite.org/).

Building a site this way has a number of benefits. Since you no longer need a server instance to
run a RDBMS, your hosting cost would be significantly lower--possibly zero even. You don't have to
worry about scaling as all computation occurs on your visitors' machines. No worries about 
hackers defacing your site either. Static files are, for the most part, invulnerable to attacks. 

From a visitor's perspective the experience is excellent. As the database is local, data queries
will finish nearly instantaneously. No waiting for pages to load. Requested information will 
simply appear.

Of course, only certain type of websites can work with a client-side database. You're limited to 
read-only access. For something like a CMS, that's sufficient.

For this exercise we're going to use the contents from a real website. 
[Real World Tech](https://www.realworldtech.com/), ran by 
[David Kanter](https://www.linkedin.com/in/kanterd/), was an online publication that provided 
in-depth articles about CPU architecture. Currently, the site is dormant, kept alive mainly for 
historic record. The data set covers a timespan of two decades, with 374 articles in total. 

## Basic approach

The database in question is around 14 MB in size--or 5 MB after compression. On sub-par internet
connection it could a few seconds to download. In order to avoid long delay prior to the first 
contentful paint, we're going to handle the initial page load differently. When SQLite performs
a read operation, instead of returning the data immediaitely we'll send a HTTP range request to the
server for that chunk. Only a small portion of the database file will be retrieved as a result of 
the initial queries.

After the page has rendered, we initiate the full download. When that finishes, we close the 
database and reopen it using the in-memory object as the virtual file. 

So our backend API is going to end up having two sets of functions: one asynchronous the other 
synchronous.

## Database schema

The database schema for our website is relatively simple:

![Database schema](images/sqlite-rwt-schema.svg)

The table 
[posts](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-posts.sql)
holds the articles, while 
[users](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-users.sql),
[tags](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-tags.sql),
and 
[categories](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-categories.sql)
hold additional information.

As its name suggests, 
[posts_wo_contents](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-posts-wo-contents.sql)
mirrors `posts` except for the `content` column. It exists to enable quicker page load. Its more 
compact size allows SQLite to fetch less data during the stage when the app is reading the 
database file using HTTP range requests (as discussed in the previous section).

Missing from the diagram above is the 
[search](https://github.com/chung-leong/zigar/blob/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/zig/sql/create-search.sql) 
table. It's a [FTS5](https://sqlite.org/fts5.html) virtual table. It functions basically as an 
full-text index for the table `posts`. It's an 
[external content table](https://sqlite.org/fts5.html#external_content_tables), so it's also like a
view.

## Getting started

Okay, let us get started building the site. As usual, we start out by creating a new Vite 
project:

```sh
npm create vite@latest
```
```
│
◇  Project name:
│  sqlite-rwt
│
◇  Select a framework:
│  React
│
◇  Select a variant:
│  JavaScript + SWC
│
◇  Use rolldown-vite (Experimental)?:
│  No
│
◇  Install with npm and start now?
│  No
│
◇  Scaffolding project in /home/rwiggum/sqlite...
│
└  Done. Now run:

  cd sqlite-rwt
  npm install
  npm run dev
```

Go into the directory and install the necessary files:

```sh
cd sqlite
npm install
npm install --save-dev rollup-plugin-zigar
```

Go to the [zig-sqlite's Github page](https://github.com/vrischmann/zig-sqlite) and 
copy the "Download ZIP" link:

![Github](images/github-zig-sqlite-download.png)

Go back to the terminal, create the sub-directory `zig`, and cd to it:

```sh
mkdir zig
cd zig
```

Create an empty `build.zig`:

```sh
touch build.zig
```

Run "zig fetch --save " on the copied URL:

```sh
zig fetch --save https://github.com/vrischmann/zig-sqlite/archive/refs/heads/master.zip
```

That'll fetch the package and create a `build.zig.zon` listing it as a dependency. The empty 
`build.zig` only exists to enable the `fetch --save` command. It won't be used. The import of 
the package happens in `build.extra.zig`. Create a bare-bone copy by running the following command:

```sh
npx zigar extra
```

In `getImports()`, add sqlite as a dependency and as an import:

```zig
pub fn getImports(b: *std.Build, args: anytype) []const std.Build.Module.Import {
    const sqlite = b.dependency("sqlite", .{
        .target = args.target,
        .optimize = args.optimize,        
        .fts5 = true,
    }).module("sqlite");
    return &.{
        .{ .name = "sqlite", .module = sqlite },
    };
}
```

Note the enabling of [FTS5](https://sqlite.org/fts5.html).

To enable the Zigar plugin, open `vite.config.js` and insert the following:

```js
import react from '@vitejs/plugin-react-swc'
import zigar from 'rollup-plugin-zigar'
import { defineConfig } from 'vite'

export default defineConfig({
  plugins: [
    react(),
    zigar({ optimize: 'ReleaseSmall', multithreaded: true }),
  ],
  server: {
    headers: {
      'Cross-Origin-Opener-Policy': 'same-origin',
      'Cross-Origin-Embedder-Policy': 'require-corp',
    }
  },
  assetsInclude: [ '**/*.db' ],
})
```

We need to hardcore the Zig optimization level to `ReleaseSmall` because zig-sqlite wouldn't 
compile under `Debug`. One of SQLite's functions apparently has too many local variables for 
WebAssembly.

We're planning to use an async data source as a virtual file so we need to enable multithreading.
Multithreading in turn requires shared memory, which is available only when certain HTTP headers
are present. We instruct Vite's test server to provide these. When we deploy the app, we'll need
to configure the production server to do the same.

## First database functions

With the project set up, it's time to start coding. In the `zig` sub-directory create 
`database.zig`. We'll start out with two functions:

```zig
const std = @import("std");

const sqlite = @import("sqlite");

var database: ?sqlite.Db = null;
var database_id: usize = 0;

pub fn open(path: [:0]const u8) !void {
    if (database != null) return;
    database = try sqlite.Db.init(.{
        .mode = .{ .File = path },
        .open_flags = .{},
        .threading_mode = .SingleThread,
    });
    database_id += 1;
}

pub fn close() void {
    if (database == null) return;
    database.?.deinit();
}
```

So we import [zig-sqlite](https://github.com/vrischmann/zig-sqlite#zig-sqlite) and use its 
functions to open and close a SQLite database. Nothing complicate. We increment a counter when we
open the file. We'll use that later to detect stale prepared statements.

We are not going to import `database.zig` into JavaScript directly. We're going to use a second
file `backend.zig`, which contains the following:

```zig
const std = @import("std");

const zigar = @import("zigar");

pub const database = @import("./database.zig");

var work_queue: zigar.thread.WorkQueue(database) = .{};

pub const remote = struct {
    pub const shutdown = work_queue.promisify(.shutdown);
    pub const open = work_queue.promisify(database.open);
    pub const close = work_queue.promisify(database.close);
};
```

Our functions in `database.zig` are made available through the namespace `database`. Meanwhile, 
we have a second namespace `remote`, which contains the promisified versions of the same 
functions. When they're called, the actual work is offloaded to a worker thread. 

## Setting up virtual file systems

Open `App.jsx` in the `src` directory and add these imports:

```jsx
import { __zigar, remote } from '../zig/backend.zig';
import { WebFile } from './web-file.js';
import rwt from './assets/rwt.db';
```

`WebFile` is a class we developed in [an earlier tutorial](Client-side-SQLite-with-remote-file). It
implements the [file interface][https://github.com/chung-leong/zigar/wiki/File-interface], allowing
it to be used as a virtual file. The code looks like this:

```js
export class WebFile {
  static async create(url, prefetch = 16384) {
    const resp = await fetch(url, {
      headers: {
        Range: `bytes=0-${prefetch - 1}`,
      },
    });
    const data = await resp.bytes();
    let size;
    if (resp.status === 206) {
      const range = resp.headers.get("content-range");
      size = parseInt(range.slice(range.indexOf('/') + 1));   // e.g. "bytes 0-16384/1261568"
    } else {
      size = data.length;
    }
    const self = new WebFile();
    self.url = url;
    self.size = size;
    self.pos = 0;
    self.cache = data;
    return self;
  }
  
  async pread(len, offset) {
    const end = offset + len;
    if (end <= this.cache.length) {
      return this.cache.slice(offset, end);
    }
    const resp = await fetch(this.url, {
      headers: {
        Range: `bytes=${offset}-${end - 1}`,
      },
    });
    if (!resp.headers.get('content-range')) {
      throw new Error('Missing range header');
    }
    const buffer = await resp.arrayBuffer();
    return new Uint8Array(buffer);
  }

  async read(len) {
    const chunk = await this.pread(len, this.pos);
    this.pos += chunk.length;
    return chunk;
  }

  tell() {
    return this.pos;
  }

  seek(offset, whence) {
    let pos = -1;
    switch (whence) {
      case 0: pos = offset; break;
      case 1: pos = this.pos + offset; break;
      case 2: pos = this.size + offset; break;
    }
    if (!(pos >= 0 && pos <= this.size)) throw new Error('Invalid argument');
    this.pos = pos;
    return pos;
  }
}
```

It starts out by performing a 
[HTTP range request](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Range_requests) 
for the initial chunk of the file. SQLite acccesses this area very frequently so we cache it in
memory. The response to this request also tells us the size of the file. From here on read 
operations either get translated into additional range requests or are satisfied by the cache.

Further down in `App.jsx`, create an instance of this class (a promise, actually) and return
it when an [open](Event-%E2%80%A3-open) event occurs: 

```jsx
const remoteFile = WebFile.create(rwt);
let localFile = null;

__zigar.on('open', ({ path }) => {
  switch (path) {
    case 'remote.db':
      return remoteFile;
    case 'local.db':
      return localFile;
    default: return false;
  }
});
__zigar.on('mkdir', () => true);
__zigar.on('rmdir', () => true);
```

We also add listeners for `mkdir` and `rmdir` since we know SQLite uses them for locking purpose.

`localFile` will eventually become be a `Uint8Array` holding the full content of the database file.
We'll work on that part later. For now, let us verify that our functions work:

```jsx
await remote.open('/remote.db');
await remote.close();
```

Before you can start up Vite you'll of course need `rwt.db`. Download the file from 
[here](https://github.com/chung-leong/zigar/tree/main/rollup-plugin-zigar/demos/vite/sqlite-rwt/src/assets/rwt.db)
and move it into `src/assets`. Earlier, we've set up Vite to recognize `.db` file as an asset. So 
importing the file yields an URL to the file.

Once that's done, run `npm run dev` and open the test link. Initial compilation of SQLite might 
take a while so be patient. If you eventually see the Vite boilerplate, that no errors occurred. 
Open the development console to see what see went wrong if you get a blank screen.

## The first database query

The SQL statement below is used to retrieve a list of posts in reverse chronological order for use
in the main page: 

```sql
SELECT
  a.id,
  a.slug, 
  a.date, 
  a.title, 
  a.excerpt,
  NULL as content,
  b.name || '|' || b.slug AS author, 
  (
	SELECT group_concat(d.name || '|' || d.slug, ',') 
	FROM post_tags c 
	INNER JOIN tags d ON c.tag_id = d.id 
	WHERE c.post_id = a.id
  ) AS tags,
  (
	SELECT group_concat(d.name || '|' || d.slug, ',') 
	FROM post_categories c 
	INNER JOIN categories d ON c.category_id = d.id 
	WHERE c.post_id = a.id
  ) AS categories
FROM posts_wo_contents a 
INNER JOIN users b ON a.author_id = b.id
ORDER BY a.date DESC
LIMIT ?
OFFSET ?;
```

While it might look complicated, it's actually fairly straightforward. We use one sub-query to 
retrieve tags attached to a post and another to retrieve the categories it falls into. We then 
concatenate these lists into comma-delimited strings. 

With SQLite, sub-queries typically yield better performance than the equivalent operation through
with the help of table joints. That's why we're using them here.

As our SQL statements are going to be fairly long, it's more manageable to keep each of them in a 
separate file (as opposed to embedded them in our source code). Create the sub-directory `sql` in 
the `zig` directory and save the statement above as `get-posts.sql`.

In `database.zig`, add the following function:

```zig
fn SQL(comptime path: []const u8) type {
    return struct {
        const sql = @embedFile(path);
        const StatementType = sqlite.StatementType(.{}, sql);
        var statement: ?StatementType = null;
        var for_database_id: usize = 0;

        pub fn prepare() !*StatementType {
            if (database == null) return error.NoDatabaseConnection;
            // free the statement if it's not from the current connection
            if (statement != null and for_database_id != database_id) {
                statement.?.deinit();
                statement = null;
            }
            // prepare the statement if it hasn't been prepared already
            if (statement == null) {
                statement = try database.?.prepare(sql);
                for_database_id = database_id;
            }
            return &statement.?;
        }
    };
}
```

It defines a new namespace for a particular SQL statement (stored in `path`). This namespace
has two variables: `statement` stores the prepared statement itself while `for_database_id` is 
used to ensure it is referencing the active database connection. 

After that, define a struct with fields matching the query columns and a function that executes 
the prepared statement:

```zig
const Post = struct {
    id: usize,
    slug: []const u8,
    date: f64,
    title: []const u8,
    excerpt: []const u8,
    content: ?[]const u8 = null,
    author: []const u8,
    tags: []const u8,
    categories: []const u8,
};

pub fn getPosts(allocator: std.mem.Allocator, offset: usize, limit: usize) ![]Post {
    var stmt = try SQL("sql/get-posts.sql").prepare();
    defer stmt.reset();
    return stmt.all(Post, allocator, .{}, .{ limit, offset });
}
```

In `backend.zig`, add the promisified version of the function in `remote`:

```zig
    pub const getPosts = work_queue.promisify(database.getPosts);
```

At this point, let us add some 
[comptime functions](https://github.com/chung-leong/zigar/wiki/Meta-types) 
that control how data is interpreted on the JavaScript side. First add the following statement in 
`backend.zig`:

```zig
pub const @"meta(zigar)" = @import("./meta.zig");
```

Then create `meta.zig` iteself:

```zig
const std = @import("std");

pub fn isFieldString(comptime T: type, comptime _: std.meta.FieldEnum(T)) bool {
    return true;
}

pub fn isDeclPlain(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
    return true;
}
```