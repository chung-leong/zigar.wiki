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

At the moment our server is very, very rudimentary. Let us make it a bit more sophisticated. We
will change the page handler so that it retrieve the document body from Node.js. Thanks to garbage
collection, text generation is much easier in JavaScript than in Zig.

```zig
const Responder = *const fn (std.mem.Allocator, []const u8) error{Unexpected}![]u8;

var responders: [4]?Responder = .{ null, null, null, null };

fn page_handler(ctx: *Context, id: usize) !void {
    if (responders[id]) |f| {
        if (f(ctx.allocator, ctx.request.uri orelse "")) |data| {
            return try ctx.respond(.{
                .status = .OK,
                .mime = http.Mime.HTML,
                .body = data,
            });
        } else |_| {
            std.debug.print("Responder failed\n", .{});
        }
    }
    try ctx.respond(.{ .status = .@"Service Unavailable" });
}
```

Change the id for the root route to 0:

```zig
        Route.init("/").get(@as(usize, 0), page_handler).layer(),
```

At the bottom of `server.zig`, we add a function for responder assignment:

```zig
pub fn setResponder(id: usize, f: ?Responder) void {
    if (id < responders.len) {
        if (responders[id]) |previous| {
            zigar.function.release(previous);
        }
        responders[id] = f;
    }
}
```

We call this function in `index.js`:

```js
import { readFile } from 'fs/promises';
import { setResponder, startServer } from '../zig/server.zig';

// ...

setResponder(0, async (uri, { allocator }) => {
  const template = await readFile(new URL('template.html', import.meta.url), 'utf-8');
  const vars = {
    time: new Date(),
    uri: uri.string,
  };
  const text = template.replace(/{{(\w+)}}/g, (m0, m1) => vars[m1]);
  return allocator.dupe(text);
});
```

`template.html`, stored in `src`, looks like this:

```html
<!DOCTYPE html>
<html>
    <head>
        <title>Zigar Test Page</title>
    </head>
    <body>
        <h1>Hello world!</h1>
        <p>This page is loaded by Node.js and sent by zzz.</p>
        <p>URI: {{uri}}</p>
        <p>Time: {{time}}</p>
    </body>
</html>
```

After restarting the server, you should see the following in the browser.

![Browser](images/node-zzz-browser-js.png)

When a JavaScript function is provided as a function pointer argument, Zigar creates a native-code
"trampoline" for it. When called, it adds an entry in Node.js's event loop and waits for the main
thread to perform the actual call. The JavaScript function can be sync or async.
`zigar.function.release()` is used to free the trampoline and the associated JavaScript function
when they're no longer needed.

JavaScript memory cannot be returned to Zig, since it can be garbage-collected at an inopportune
time. Pointers contained by the return value can only point to Zig memory. The caller is expected
to provide an allocator for this purpose. The caller is also responsible for freeing any allocated
memory.

Zigar treats `std.mem.Allocator` as an optional argument. If there's one, it's placed in an
`options` object, which is always the last argument. In most cases Zigar will automatically
handle scenarios involving optional arguments. For example, the function above can be simplified
to the following:

```js
setResponder(0, async (uri) => {
  const template = await readFile(new URL('template.html', import.meta.url), 'utf-8');
  const vars = {
    time: new Date(),
    uri: uri.string,
  };
  return template.replace(/{{(\w+)}}/g, (m0, m1) => vars[m1]);
});
```

Automatic memory allocation only occurs for string-to-array and object-to-struct conversion. It
does not occur for data held in `ArrayBuffer`. The following, for example, will fail:

```js
setResponder(0, async (uri) => {
  return new Uint8Array([ 78, 79 ]);
});
```
```
ZigMemoryTargetRequired [TypeError]: Pointers in Zig memory cannot point to garbage-collected object
```

Explicit duplication through the use of `allocator.dupe()` is required.

Function pointers can, of course, point to Zig functions. Let us now add a second page, this one
handled by Zig code in a separate module.

First, create `cat.zig`:

```zig
const std = @import("std");

pub fn handleCat(allocator: std.mem.Allocator, _: []const u8) error{Unexpected}![]u8 {
    const html =
        \\ <!DOCTYPE html>
        \\ <html>
        \\ <body>
        \\ <h1>Meow!</h1>
        \\ </body>
        \\ </html>
    ;
    return allocator.dupe(u8, html) catch error.Unexpected;
}
```

Then add a new route in `server.zig`:

```zig
    var router = try Router.init(allocator, &.{
        Route.init("/").get(@as(usize, 0), page_handler).layer(),
        Route.init("/cat").get(@as(usize, 1), page_handler).layer(),
```

In `index.js`, importer the responder function:

```
import { handleCat } from '../zig/cat.zig';
```

And set it:

```
setResponder(1, handleCat);
```

Finally, add a link to the page in `template.html`:

```html
        <p><a href="/cat">Cat</a></p>
```

When you restart the server and click to the link, you'll see this:

![Browser](images/node-zzz-browser-zig.png)

Okay, the effect is rather underwhelming. But now we have a web server that generates contents
using two very different programming languages. That's kidna neat.

## Configuring the app for deployment

Follow the same steps as described in the [the hello world example](Hello-world-(Node)).
First change the import statements:

```js
import { handleCat } from '../lib/cat.zigar';
import { setResponder, startServer } from '../lib/server.zigar';
```

Then create `node-zigar.config.json`:

```json
{
  "optimize": "ReleaseSmall",
  "modules": {
    "lib/server.zigar": { 
        "source": "zig/server.zig"
    },
    "lib/cat.zigar": {
        "source": "zig/cat.zig"
    }
  },
  "targets": [
    { "platform": "linux", "arch": "x64" },
    { "platform": "linux", "arch": "arm64" }
  ]
}
```

And build the libraries:

```
npx node-zigar build
```

When you run the app again, you'll notice that zzz's debug output is gone.

## Source code

You can find the complete source code for this example
[here](../tree/main/node-zigar/demos/node/zzz).

## Conclusion

I hope this example gave you some ideas of what can be done with Zigar. It's simply a tech
demo, not a serious attempt at building a web server. A real server would certainly function
differently. Instead of contacting Node.js on every request, a real server would probably
employ some kind of caching mechanism. It would probably provide an API for selectively
invalidating cached pages. Perhaps in the future we'll build something like this.