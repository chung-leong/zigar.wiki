In this example we're going to use the [MyZql](https://github.com/speed2exe/myzql) library to
store and retrieve data from a MariaDB/MySql database. It demonstrates how to create an async
API.

As always, we begin by creating the basic app skeleton:

```sh
mkdir myzql
cd myzql
npm init -y
npm install node-zigar
mkdir src zig
```

Create a customizable copy of `build.zig` by running the following command:

```sh
cd zig
npx node-zigar build-custom
```

Then install [MyZql](https://github.com/speed2exe/myzql):

```sh
zig fetch https://github.com/speed2exe/myzql/archive/refs/tags/0.13.2.tar.gz
```

MyZql doesn't have a `build.zig.zon` currently so we can't use the `--save` option. We have to
manually create the `build.zig.zon` for this project:

```zig
.{
    .name = "mysql-test",
    .version = "0.0.0",
    .dependencies = .{
        .myzql = .{
            .url = "https://github.com/speed2exe/myzql/archive/refs/tags/0.13.2.tar.gz",
            .hash = "1220fabc6675903f26431b0f9ca97f5d0f7ee69dea89586300d35a7ba370d4e0a356",
        },
    },
    .paths = .{
        "build.zig",
        "build.zig.zon",
        "src",
    },
}
```

Make sure the hash matches the one given by the `zig fetch` command.

Open `build.zig` and add zzz as a dependency:

```zig
    const zigar = b.createModule(.{
        .root_source_file = .{ .cwd_relative = zig_path ++ "zigar.zig" },
    });
    const myzql = b.dependency("myzql", .{}).module("myzql");
```


And insert it into the list of imports:

```zig
    const imports = [_]std.Build.Module.Import{
        .{ .name = "zigar", .module = zigar },
        .{ .name = "myzql", .module = myzql },
    };
```

Save the following code as `mysql.zig`:

```zig
const std = @import("std");
const zigar = @import("zigar");
const myzql = @import("myzql");
const Conn = myzql.conn.Conn;

const DatabaseParams = struct {
    host: []const u8,
    port: u16 = 3306,
    username: [:0]const u8,
    password: [:0]const u8,
    database: [:0]const u8,
    threads: usize = 1,
};

var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};

pub fn openDatabase(params: DatabaseParams) !void {
    try work_queue.init(.{
        .allocator = zigar.mem.getDefaultAllocator(),
        .n_jobs = params.threads,
        .thread_start_params = .{params},
    });
    errdefer work_queue.deinit();
    try work_queue.wait();
}

pub fn closeDatabase() void {
    work_queue.deinit();
}

const thread_ns = struct {
    threadlocal var client: Conn = undefined;

    pub fn onThreadStart(params: DatabaseParams) !void {
        const address = try std.net.Address.parseIp(params.host, params.port);
        client = try Conn.init(
            zigar.mem.getDefaultAllocator(),
            &.{
                .username = params.username,
                .password = params.password,
                .database = params.database,
                .address = address,
            },
        );
        errdefer client.deinit();
        try client.ping();
    }

    pub fn onThreadEnd() void {
        client.deinit();
    }
};
```

`zigar.thread.WorkQueue` is a parameterized `struct` that contains a non-blocking queue and a
number of threads. When we push work units onto the queue, one of the threads will pick it up and
perform it. The types of work that can be performed are contained in the namespace passed to it,
`thread_ns` in this case. At the moment we only have the initialization function `onThreadStart()`
and the clean-up function `onThreadEnd()`. As their names suggest, these are run in each thread
when it starts and when it ends.

Here, `onThreadEnd()` tries to connect to the database. If successful, it stores the connection
in a `threadlocal` variable. It receives parameters from `WorkQueue`, which in turns receives
them from `openDatabase()`.

`openDatabase()` calls `work_queue.wait()` to ensure that all threads have successfully open a
connection. If any calls to `onThreadStart()` had resulted in an error, `wait()` would return
that error.

`onThreadEnd()` closes each thread's database connection. Since it accepts no arguments, there
was no need to provide `thread_end_params` to `work_queue.init()`.

To test our code we need a working MySql or MariaDB server. If you have Docker installed on your
computer, getting one up is easy enough:

```sh
docker run --detach --name some-mariadb --env MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 mariadb:latest
```

The following command yields the IP address of the server:

```sh
docker inspect --format '{{ .NetworkSettings.IPAddress }}' some-mariadb
```
```
172.17.0.2
```

And this one is for connecting to the server:

```sh
docker run -it --rm mariadb mariadb --host 172.17.0.2 --user root --disable-ssl
```

Run the following SQL script to create a test database:

```sql
CREATE USER zig_user IDENTIFIED BY 'password123';
GRANT SELECT, INSERT, UPDATE, DELETE ON *.* TO zig_user;
CREATE DATABASE testdb;
USE testdb;
CREATE TABLE person (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    age INT
);
INSERT INTO person (name, age) VALUES ('Tony Stark', 53);
EXIT;
```

Now, create `index.js` in the `src` sub-directory:

```js
import { closeDatabase, openDatabase } from '../zig/mysql.zig';

openDatabase({
  host: '172.17.0.2',
  username: 'zig_user',
  password: 'password123',
  database: 'testdb',
  threads: 4,
});
closeDatabase();
```

Add a script command to `package.json`:

```json
  "scripts": {
    "start": "node --loader=node-zigar --no-warnings src/index.js",
```

Then run the script:

```sh
npm run start
```

