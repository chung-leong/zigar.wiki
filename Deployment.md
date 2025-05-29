## Sider-side code 

node-zigar (and bun-zigar) allows you to import functions from `.zig` files:

```js
import { tar, startup, shutdown } from '../zig/tar.zig';
```

This feature is designed to make Zig more approachable to JavaScript programmers. It mimicks the
behavior of JavaScript, where modules and their source files are one and the same. To know which
file to edit, you just need to look at the import statement.   

Of course, Zig is not a run-from-source language. Compilation happens ahead of time and not 
just-in-time. Modules are binary files containing machine instructions. They're dynamically loaded
libraries (`.dll` in Windows, `.so` in Linux, and `.dynlib` in MacOS). While it's convenient during
development to threat `.zig` files like `.js` files, at some point we need to stop the pretense.

When a JavaScript + Zig application is deployed onto a server, the `.js` files are needed as well
as the libraries generated from Zig source code. The `.zig` files themselves are not need on the 
server. Import statements in JavaScript need to be updated beforehand to avoid a situation where 
we have references in our code pointing to non-existing files. 

Zigar gives you two options. An import statement can point to a `.zigar` module directory:

```js
import { tar, startup, shutdown } from '../lib/tar.zigar';
```

Or it can point to a standalone loader that loads that particular module:

```js
import { tar, startup, shutdown } from './tar.js';
```

The first approach has the advantage that the module get recompiled automatically when the source 
code changes. It's more convenient when your Zig code will experience continual development. 

The second approach has the advantage that the standalone loader frees your app from dependency on
node-zigar at runtime. The command-line flag `--loader=node-zigar` will no longer be required. It 
also allows you to run your app in other JavaScript runtimes like [Deno](https://deno.com/) and 
[Bun](https://bun.sh/).

Use the second approach when you plan to deploy a library on [npm](https://npmjs.com).

The [`modules`](Option-‣-modules) option in `node-zigar.config.json` maps module paths to source 
paths. The `loader` field determines whether a standalone loader gets generated.

## Client-side code 

Client-side JavaScript code always undergoes a transform, even during development, so there's no
need to adjust import statements. rollup-plugin-zigar or zigar-loader, once configured, will 
provide the correct module loading code to Rollup/WebPack.

Zig code that uses threads introduce one deployment complication: the web page must be
[cross-origin isolated](https://developer.mozilla.org/en-US/docs/Web/API/Window/crossOriginIsolated). 
The following HTTP header must accompany the response:

```http
Cross-Origin-Opener-Policy: same-origin
Cross-Origin-Embedder-Policy: require-corp
```

In practice, this means you cannot deploy such code on many free web-hosting services, with 
GitHub pages being a prime example. Luckily, [Cloudflare](https://www.cloudflare.com/)'s free tier
does allow the altering of HTTP headers. Simply put a file by the name of `_headers` at the root
level with the following rule:

```http
/*
  Cross-Origin-Opener-Policy: same-origin
  Cross-Origin-Embedder-Policy: require-corp
```

This project's [web-site](https://zigar.net/) along with all its demos are hosted there.
