In this example we're going to create an app that calculates the SHA-1 digests of files.
With the help of Zig, naturally.

First, we'll create the basic skeleton:

```sh
npm init electron-app@latest sha1
cd sha1
mkdir zig
npm install --save node-zigar
```

We tinker with the HTML page slightly, bringing in a script file for the renderer:

```html
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'" />
    <title>SHA-1 digest</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <h2 id="heading">Use file menu to open a file</h2>
  </body>
  <script src="./renderer.js"></script>
</html>
```

The script file `renderer.js` exposes a function that update the text of the heading element:

```js
const heading = document.getElementById('heading')

window.electronAPI.onShowHash((value) => {
  heading.textContent = value;
});
```

We then add the following bridging code to `preload.js` so the function is accessible from 
the app's main process:

```js
const { contextBridge, ipcRenderer } = require('electron')

contextBridge.exposeInMainWorld('electronAPI', {
  onShowHash: (callback) => ipcRenderer.on('show-hash', (_event, value) => callback(value)),
});
```

At the top of `index.js`, we add `dialog` and `Menu` to the require statement:

```js
const { app, dialog, BrowserWindow, Menu } = require('electron');
```

Further down, we add the following code at end of the function `createWindow`:

```js
  // Open the DevTools.
  // mainWindow.webContents.openDevTools();

  const onOpenlick = async () => {
    const { canceled, filePaths } = await dialog.showOpenDialog({ properties: [ 'openFile' ]});
    if (!canceled) {
      const [ path ] = filePaths;
      mainWindow.webContents.send('show-hash', path);
    }
  };
  const isMac = process.platform === 'darwin'
  const menuTemplate = [
    (isMac) ? {
      label: app.name,
      submenu: [
        { role: 'quit' }
      ]
    } : null,
    {
      label: '&File',
      submenu: [
        { label: '&Open', click: onOpenlick },
        { type: 'separator' },
        isMac ? { role: 'close' } : { role: 'quit' }
      ]
    },
  ].filter(Boolean);
  const menu = Menu.buildFromTemplate(menuTemplate)
  Menu.setApplicationMenu(menu);
```

Initially, our UI code merely display the path to the selected file. After verifying that it works 
as expected, we add our Zig code, `sha1.zig`:

```zig
const std = @import("std");

pub fn sha1(bytes: []const u8) [std.crypto.hash.Sha1.digest_length * 2]u8 {
    var digest: [std.crypto.hash.Sha1.digest_length]u8 = undefined;
    std.crypto.hash.Sha1.hash(bytes, &digest, .{});
    return std.fmt.bytesToHex(digest, .lower);
}
```

At the top of `index.js`, we add require statements that activate Zig support and import the 
function:

```js
require('node-zigar/cjs');
const { sha1 } = require('../src/sha1.zig');
```

We also need the function for reading a file's content:

```js
const { readFile } = require('fs/promises');
```

We then modify `onOpenClick` so it does what we intend:

```js
  const onOpenlick = async () => {
    const { canceled, filePaths } = await dialog.showOpenDialog({ properties: [ 'openFile' ]});
    if (!canceled) {
      const [ path ] = filePaths;
      const data = await readFile(path);
      const hash = sha1(data).string;
      mainWindow.webContents.send('show-hash', hash);
    }
  };
```