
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
npm install rollup rollup-plugin-zigar @rollup/plugin-node-resolve 
```

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!", .{});
}
```

```js
export { hello } from '../zig/hello.zig';
```

```js
import nodeResolve from '@rollup/plugin-node-resolve';
import zigar from 'rollup-plugin-zigar';

const input = './src/index.js';

export default [
  {
    input,
    plugins: [
      zigar({ optimize: 'ReleaseSmall' }),
      nodeResolve(),
    ],
    output: {
      file: './dist/index.js',
      format: 'esm',
    },
  },
];
```

```
Welcome to Node.js v20.10.0.
Type ".help" for more information.
> const { hello } = await import('./dist/index.js');
```

```
Uncaught TypeError: fetch failed
    at Object.fetch (node:internal/deps/undici/undici:11730:11)
    at async WebAssemblyEnvironment.instantiateWebAssembly (file:///.../hello/node_modules/zigar-runtime/dist/index.js:5150:22)
    at async file:///.../hello/node_modules/zigar-runtime/dist/index.js:5157:28 {
  cause: Error: not implemented... yet...
```

```js
  Zigar({ 
    optimize: 'ReleaseSmall', 
    useReadFile: true,  // <---
  }),
```

```js
  Zigar({ 
    optimize: 'ReleaseSmall', 
    embedWASM: true,  // <---
  }),
```

```
Welcome to Node.js v20.10.0.
Type ".help" for more information.
> const { hello } = await import('./dist/index.js');
undefined
> hello();
Hello world!
undefined
> 
```

## Creating CommonJS library

```js
    input,
    plugins: [
      zigar({ 
        optimize: 'ReleaseSmall', 
        embedWASM: true, 
        topLevelAwait: false,  // <---
      }),
      nodeResolve(),
    ],
    output: {
      file: './dist/index.cjs',
      format: 'cjs',  // <---
    },
```

## Creating UMD library

```js
    input,
    plugins: [
      zigar({ 
        optimize: 'ReleaseSmall', 
        embedWASM: true, 
        topLevelAwait: false,
      }),
      nodeResolve(),
    ],
    output: {
      file: './dist/index.umd.cjs',
      format: 'umd',  // <---
      name: 'Hello',  // <---
    },
```