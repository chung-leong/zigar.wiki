```sh
npm create @quick-start/electron@latest
```
```
Need to install the following packages:
@quick-start/create-electron@1.0.23
Ok to proceed? (y) 
✔ Project name: … lua
✔ Select a framework: › react
✔ Add TypeScript? … [No] / Yes
✔ Add Electron updater plugin? … [No] / Yes
✔ Enable Electron download mirror proxy? … [No] / Yes
```

```sh
cd lua
npm install
npm install --save node-zigar
npm install --save-dev electron-vite
mkdir zig
```

```sh
cd zig
```


```
zig fetch --save https://github.com/natecraddock/ziglua/archive/486f51d3acc61d805783f5f07aee34c75ab59a25.zip
```

```
zig fetch --save https://github.com/natecraddock/ziglua/archive/486f51d3acc61d805783f5f07aee34c75ab59a25.tar.gz
```

```js
require('node-zigar/cjs')
const { createLua, freeLua, runLuaCode } = require('../../zig/lua.zig')

const lua = createLua()
runLuaCode(lua, 'print "Hello world"')
freeLua(lua)
```