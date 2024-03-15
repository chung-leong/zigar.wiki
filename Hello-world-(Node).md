
## Creating test project 

```sh
mkdir hello
cd hello
npm init -y
```

```sh
mkdir src zig
```

```sh
npm install node-zigar
```

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!", .{});
}
```

```js
import { hello } from '../zig/hello.zig';

hello();
```

```json
  "type": "module",
  "scripts": {
    "start": "node --loader=node-zigar --no-warnings src/index.js"
  },
```

```sh
npm run start
```

```
Hello world!
```

## Using CommonJS version

```js
require('node-zigar/cjs');
const { hello } = require('../zig/hello.zig');
hello();
```

```json
  "scripts": {
    "start": "node --loader=node-zigar --no-warnings src/index.js",
    "start:cjs": "node src/index.cjs"
  },
```

```sh
npm run start:cjs
```

```js
const { createRequire } = await import('node-zigar/cjs');
const { hello } = createRequire(import.meta.url)('../zig/hello.zig');
hello();
```

```json
  "scripts": {
    "start": "node --loader=node-zigar --no-warnings src/index.js",
    "start:cjs": "node src/index.cjs",
    "start:async": "node src/index.async.js"
  },
```

```sh
npm run start:async
```

## Configuring project for deployment

When you use `import` or `require` on a Zig file, node-zigar will place the resultant library 
file at a temporary location. At the root level of the app you will notice a `zigar-cache` 
sub-directory with the following structure:

```
📁 zigar-cache
  📁 zig-6c2c904
    📁 Debug
      📁 hello.zigar
        📑 linux.x64.so
      📁 node-zigar-addon
        📑 linux.x64.node
```

`hello.zigar` is a node-zigar module. It's a directory containing dynamic-link libraries for 
different platforms. `node-zigar-addon` is the Node.js native addon used to load node-zigar 
modules. It too comes in platform-specific versions.

The files in the cache directory aren't ones we want delivered to end-users. They're compiled at the 
`Debug` level and are therefore large and slow. Moreover, they only cover the platform we're using 
for development (Linux in this case) and might not match the eventual server environment.

To prepare our app for deployment, we first change the `import` statement so that it references a 
`.zigar` instead, stored at a more permanent location:

```js
import { hello } from '../lib/hello.zigar';

hello();
```

We then create a configure file for node-zigar with the help of its CLI script:

```sh
npx node-zigar init
```

`node-zigar.config.json` will be populated with some default options:

```json
{
  "optimize": "ReleaseSmall",
  "sourceFiles": {},
  "targets": [
    {
      "platform": "linux",
      "arch": "x64"
    }
  ]
}
```

`sourceFiles` maps `.zigar` modules to source files. Paths are relative to the config file.

`optimize` can be `Debug`, `ReleaseSafe`, `ReleaseSmall`, or `ReleaseFast`.

`targets` is a list of cross-compile targets. `platform` and `arch` can be one of the possible values
returned by [`os.platform`](https://nodejs.org/api/os.html#osplatform) and 
[`os.arch`](https://nodejs.org/api/os.html#osarch).

We insert the following into our config file:

```json
{
  "optimize": "ReleaseSmall",
  "sourceFiles": {
    "lib/hello.zigar": "zig/hello.zig"
  },
  "targets": [
    { "platform": "linux", "arch": "x64" },
    { "platform": "linux", "arch": "arm64" },
    { "platform": "linux-musl", "arch": "x64" },
    { "platform": "linux-musl", "arch": "arm64" }
  ]
}
```

Then we ask node-zigar to create the necessary library files:

```sh
npx node-zigar build
```
```
Building hello.zigar:
  linux.x64.so
  linux.arm64.so
  linux-musl.x64.so
  linux-musl.arm64.so
Building node-zigar-addon:
  linux.x64.node
  linux.arm64.node
  linux-musl.x64.node
  linux-musl.arm64.node
```

Run `npm run start` again to confirm that the configuration is correct.
