In this example we're going to build a simple multi-threaded HTTP server, utility the
[zzz](https://github.com/mookums/zzz) library.

We begin by creating the basic app skeleton:

```sh
mkdir zzz
cd zzz
npm init -y
npm install node-zigar
mkdir src zig
```

Create a customizable copy of `build.zig` by running the following command:

```sh
cd zig
npx node-zigar build-custom
```

Then install [zzz](https://github.com/mookums/zzz):

```sh
zig fetch --save https://github.com/mookums/zzz/archive/refs/heads/main.zip
```

Open `build.zig` and add zzz as a dependency:

```zig
    const zigar = b.createModule(.{
        .root_source_file = .{ .cwd_relative = zig_path ++ "zigar.zig" },
    });
    const zzz = b.dependency("zzz", .{
        .target = target,
        .optimize = optimize,
    }).module("zzz");
```

And insert it into the list of imports:

```zig
    const imports = [_]std.Build.Module.Import{
        .{ .name = "zigar", .module = zigar },
        .{ .name = "zzz", .module = zzz },
    };
```

Save the following code as `server.zig`:

```zig
const std = @import("std");
const builtin = @import("builtin");
const zigar = @import("zigar");

const zzz = @import("zzz");
const http = zzz.HTTP;

const tardy = zzz.tardy;
const Tardy = tardy.Tardy(switch (builtin.target.os.tag) {
    .linux => .io_uring,
    .windows => .busy_loop,
    else => .kqueue,
});
const Runtime = tardy.Runtime;

const Server = http.Server;
const Router = http.Router;
const Context = http.Context;
const Route = http.Route;

fn page_handler(ctx: *Context, id: usize) !void {
    const body_fmt =
        \\ <!DOCTYPE html>
        \\ <html>
        \\ <body>
        \\ <h1>Hello, World!</h1>
        \\ <p>id: {d}</p>
        \\ </body>
        \\ </html>
    ;
    const body = try std.fmt.allocPrint(ctx.allocator, body_fmt, .{id});
    return try ctx.respond(.{
        .status = .OK,
        .mime = http.Mime.HTML,
        .body = body,
    });
}

fn runServer(host: []const u8, port: u16) !void {
    const allocator = zigar.mem.getDefaultAllocator();
    defer allocator.free(host);
    var t = try Tardy.init(.{
        .allocator = allocator,
        .threading = .auto,
    });
    defer t.deinit();
    var router = try Router.init(allocator, &.{
        Route.init("/").get(@as(usize, 123), page_handler).layer(),
    }, .{});
    defer router.deinit(allocator);
    const ServerConfig = struct {
        host: []const u8,
        port: u16,
        router: *Router,
    };
    const config: ServerConfig = .{
        .host = host,
        .port = port,
        .router = &router,
    };
    const task = struct {
        fn entry(rt: *Runtime, cfg: *const ServerConfig) !void {
            var server = Server.init(rt.allocator, .{});
            try server.bind(.{ .ip = .{ .host = cfg.host, .port = cfg.port } });
            try server.serve(cfg.router, rt);
        }

        fn exit(rt: *Runtime, _: void) !void {
            try Server.clean(rt);
        }
    };
    try t.entry(&config, task.entry, void{}, task.exit);
}

pub fn startServer(host: []const u8, port: u16) !void {
    const allocator = zigar.mem.getDefaultAllocator();
    const host_copy = try allocator.dupe(u8, host);
    try zigar.thread.use(true);
    _ = try std.Thread.spawn(.{ .allocator = allocator, }, runServer, .{ host_copy, port });
}
```

The code above is adopted from zzz's
[Getting Started](https://github.com/mookums/zzz/blob/main/docs/getting_started.md) guide.
Basically, the main function was modified to run in a thread.

Then in `src`, we create `index.js`, which calls `startServer()`:

```js
import { startServer } from '../zig/server.zig';

const host = '127.0.0.1';
const port = 8080;
startServer(host, port);
console.log(`Listening at http://${host}:${port}`);
```

Before we can run the app, we need to enable ESM and the node-zigar loader in `package.json`:
```json
  "type": "module",
  "scripts": {
    "start": "node --loader=node-zigar --no-warnings src/index.js"
  },
```

Now we're ready:
```sh
npm run start
```

It'll take a moment for the Zig code to be compiled. When the compilation indicator goes away, open
a browser and go to `http://127.0.0.1:8080`. You should see the server's response:

![Browser](images/node-zzz-browser-hello-world.png)

In the console, you will see debug output from zzz:

![Console](images/node-zzz-console-1.png)

Notice how the JavaScript code doesn't go into a loop. Normally Node.js would exit at the end of
the script. In our Zig code we have used `zigar.thread.use(true)`, however. This keeps Node.js's
event loop running.

