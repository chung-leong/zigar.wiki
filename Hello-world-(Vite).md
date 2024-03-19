```sh
npm create vite@latest
```

```
Need to install the following packages:
create-vite@5.2.2
Ok to proceed? (y) y
✔ Project name: … hello
✔ Select a framework: › React
✔ Select a variant: › JavaScript + SWC
```

```sh
cd hello
npm install
```

```sh
npm install --save-dev rollup-plugin-zigar
```

```sh
mkdir zig
```

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!", .{});
}
```

```js
import react from '@vitejs/plugin-react-swc';
import zigar from 'rollup-plugin-zigar';  // <---
import { defineConfig } from 'vite';

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [ react(), zigar() ],  // <---
})
```

```js
import { useState } from 'react'
import { hello } from '../zig/hello.zig' // <---
import './App.css'
import reactLogo from './assets/react.svg'
import viteLogo from '/vite.svg'

function App() {
  const [count, setCount] = useState(0)

  return (
    <>
      <div>
        <a href="https://vitejs.dev" target="_blank">
          <img src={viteLogo} className="logo" alt="Vite logo" />
        </a>
        <a href="https://react.dev" target="_blank">
          <img src={reactLogo} className="logo react" alt="React logo" />
        </a>
      </div>
      <h1>Vite + React</h1>
      <div className="card">
        <button onClick={() => hello()}>{/* <--- */}
          Say hello
        </button>
        <p>
          Edit <code>src/App.jsx</code> and save to test HMR
        </p>
      </div>
      <p className="read-the-docs">
        Click on the Vite and React logos to learn more
      </p>
    </>
  )
}

export default App
```

```sh
npm run dev
```
```
  VITE v5.1.6  ready in 329 ms

  ➜  Local:   http://localhost:5173/
  ➜  Network: use --host to expose
  ➜  press h + enter to show help
```


Press **Ctrl-Shift-I** to open Chrome's development console. 

![Chrome dev console](images/chrome-dev-console-verbose.png)


![Chrome dev console](images/chrome-dev-console-verbose-hmr.png)

## Creating production build

```sh
npm run build
```

You will probably encounter the following error:

```
Error: [vite:esbuild-transpile] Transform failed with 1 error:
assets/index-!~{001}~.js:3130:0: ERROR: Top-level await is not available in the configured target environment ("chrome87", "edge88", "es2020", "firefox78", "safari14" + 2 overrides)
```

As of April 2024, support for top-level await is still not wide-spread enough for it be safely
assumed. To work around this issue, we need to change the settings for rollup-plugin-zigar:

```js
export default defineConfig({
  plugins: [react(), zigar({ topLevelAwait: false })],
})
```

FYI: According to [caniuse.com](caniuse.com), support for top-level await is available starting from 
Chrome 89, Edge 89, Firefox 89, and Safari 15.

```sh
npm run preview
```
