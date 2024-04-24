## Zig compiler

The recommended way of installing the Zig compiler is with 
[Zig Version Manager](https://github.com/tristanisham/zvm?#readme). ZVM helps you easily keep up to
date with the language's rapid development. Installation of the version manage is a simple one-step
process. Simply follow the 
[instructions](https://github.com/tristanisham/zvm?tab=readme-ov-file#installing-zvm) at the 
project's GitHub page.

After you have installed ZVM, run the following command in a terminal window to install the stable
version of Zig:

```sh
zvm install -D=zls 0.12.0
```

Zigar 0.11.1 is designed to work with both version 0.11.0 and 0.12.0 of the Zig compiler. If you want
to use the latest feature set offered by the language, install the development version with the 
following command:

```sh
zvm install -D=zls master
```

You may also choose to [download Zig manually](https://ziglang.org/download/).

When you're finished, run the following to verify that the compiler is available:

```sh
zig version
```
```
0.12.0
```

## Zig in web applications

Zigar provides a pair of plugins to web developers interested in Zig: **zigar-loader** and 
**rollup-plugin-zigar**. The former is designed to work with [webpack](https://webpack.js.org/).
The latter is designed to work with [rollup](https://rollupjs.org/) and 
[Vite](https://vitejs.dev/).

In the project directory, run the appropriate command to install the right plugin:

```sh
npm install --save-dev zigar-loader
```

or 

```sh
npm install --save-dev rollup-plugin-zigar
```

## Zig in server-side and desktop applications

Zigar also provides a Node.js addon capable of loading native-code Zig modules: **node-zigar**. 
It's compatiable with [Electron](https://www.electronjs.org/) (with 
[limitations](Limitations-in-Electron)) and [NW.js](https://nwjs.io/).

To install, run the following command in the project directory:

```sh
npm install node-zigar
```
---
[Configuration](Configuration)