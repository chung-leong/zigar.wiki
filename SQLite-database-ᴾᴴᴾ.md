[JavaScript](SQLite) | PHP

---
This example shows how you can use [zig-sqlite](https://github.com/vrischmann/zig-sqlite) to
retrieve and store data in a [SQLite database](https://www.sqlite.org/).

## Creating the sample app

We'll start by creating the basic directory structure:

```sh
mkdir sqlite
mkdir src zig
```

Next, we'll install [zig-sqlite](https://github.com/vrischmann/zig-sqlite), a Zig package that
provides a wrapper around the SQLite C API. As there is currently no central repository for Zig
packages, you'll need to obtain zig-sqlite from the source. First, go to the
[project's Github page](https://github.com/vrischmann/zig-sqlite). Because Zigar is currently a 
version behind Zig, you need to choose an old version of the package. 

First, click the commit history icon:

![Github - zig-sqlite](images/sqlite-github-screenshot-1.png)

Scroll down to the April 16, 2026 commit and click the `< >` "Browse repository at this point" 
button: 

![Github - zig-sqlite](images/sqlite-github-screenshot-2.png)

Click the "Code" button, right-click on "Download ZIP" and select "Copy link address":

![Github - zig-sqlite](images/sqlite-github-screenshot-3.png)

Go back to the terminal, create the sub-directory `zig`, and cd to it:

```sh
mkdir zig
cd zig
```

Create an empty `build.zig`:

```sh
touch build.zig
```

Type "zig fetch --save " then paste the copied URL and press ENTER:

```sh
zig fetch --save https://github.com/vrischmann/zig-sqlite/archive/fb73a6cca771c0c26fbab1a1f7689c23ec786257.zip
```

That'll fetch the package and create a `build.zig.zon` listing it as a dependency. The empty 
`build.zig` only exists to enable the `fetch --save` command. It won't be used. 

To import the package, create `build.extra.zig` in `zig` and add the code for `getImports()`:

```zig
const std = @import("std");

pub fn getImports(b: *std.Build, args: anytype) []const std.Build.Module.Import {
    const sqlite = b.dependency("sqlite", .{
        .target = args.target,
        .optimize = args.optimize,
    }).module("sqlite");
    return &.{
        .{ .name = "sqlite", .module = sqlite },
    };
}
```

For this example we're going to use the sample database provided by
[sqlitetutorial.net](https://www.sqlitetutorial.net/sqlite-sample-database/):

![Database schema](https://www.sqlitetutorial.net/wp-content/uploads/2015/11/sqlite-sample-database-color.jpg)

Download [chinook.zip](https://www.sqlitetutorial.net/wp-content/uploads/2018/03/chinook.zip)
and unzip the file into `sqlite`.

In your text editor, create `search.zig` in the `zig` sub-directory. Add the following code:

```zig
const std = @import("std");

const sqlite = @import("sqlite");

pub const Album = struct {
    AlbumId: ?u32 = null,
    Title: []const u8,
    ArtistId: ?u32 = null,
    Artist: []const u8,
};

pub fn search(allocator: std.mem.Allocator, path: [:0]const u8, keyword: []const u8) ![]Album {
    var db = try sqlite.Db.init(.{
        .mode = .{ .File = path },
        .open_flags = .{},
        .threading_mode = .SingleThread,
    });
    defer db.deinit();
    const sql =
        \\SELECT a.AlbumId, a.Title, b.ArtistId, b.Name AS Artist
        \\FROM albums a
        \\INNER JOIN artists b ON a.ArtistId = b.ArtistId
        \\WHERE a.Title LIKE '%' || ? || '%'
    ;
    var stmt = try db.prepare(sql);
    defer stmt.deinit();
    return try stmt.all(Album, allocator, .{}, .{keyword});
}
```

The `search` function is fairly straight forward. It opens a SQLite database and prepares a SQL 
statement. It then executes the statement and retrieves all the rows using the statement object's
`all` method.

After creating the zig file, create `index.php` in `src`:

```php
<?php

$m = zigar_use(__DIR__ . '/../zig/search.zig');

$path = __DIR__ . '/../chinook.db';
$keyword = $_GET['q'] ?? '';
$results = ($keyword) ? $m->search($path, $keyword) : [];
header('Content-Type: text/html; charset=utf-8');

?>
<html>
<head>
    <title>Album Search</title>
</head>
<body>
    <form>
        <input name="q"> <button>Search</button> 
    </form>
    <hr>
    <ul>
        <?php foreach($results as $album): ?>
            <li>
                <b><?= $album->Title ?></b> 
                by <i><?= $album->Artist ?></i> 
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
```

Now run the PHP development server:

```sh
php -S localhost:8080
```

Then open http://localhost:8080/src/ in a browser. It'll take a while for the compiler to 
create the module. When the form finally appears, search for "music". You should see something 
like this:

![Screen shot](images/sqlite-search-screenshot-1.png)

## JSON output

Suppose we want the search results to be JSON instead. In `src`, create `search.php`:

```php
<?php

$m = zigar_use(__DIR__ . '/../zig/search.zig');

$path = __DIR__ . '/../chinook.db';
$keyword = $_GET['q'] ?? '';
$result = $m->search($path, $keyword);
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_PRETTY_PRINT);
```

When you go to http://localhost:8080/src/search.php?q=music, this is what you'll see:

![Screen shot](images/sqlite-search-screenshot-2.png)

That's not what we want. Because `[]const u8` is a pointer to a slice of `u8`, `json_encode()`
turns the `Title` field to an array of numbers. We need to attach a [meta type](Meta-types-ᴾᴴᴾ)
to the field to change its JSON representation. In `search.zig`, add the following at the bottom:

```zig
pub const @"meta(zigar)" = struct {
    pub fn isFieldString(comptime T: type, comptime _: std.meta.FieldEnum(T)) bool {
        return true;
    }
};
```

This implementation of `isFieldString()` tells Zigar that all occurences of `u8` and `u16` should 
be treated as text strings. After its addition the script will give us the correct results:

![Screen shot](images/sqlite-search-screenshot-3.png)

## Performing searches in a thread



## Source code

You can find the complete source code for this example
[here](../tree/main/php-zigar/demos/sqlite).

## Conclusion

I hope this example gave you a pretty good idea on what you can and cannot do with zig-sqlite.
The library is very much designed with Zig programming in mind. A lot of things happen at
comptime. As such, using it only makes sense if you're going to write most of your backend code in
Zig. You can't really expose zig-sqlite's functionalities piecemeal to the JavaScript side.

---
[Additional examples](Additional-examples).
