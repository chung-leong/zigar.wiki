In this example we're going to build a dekstop app that apply a filter on an image. We'll first
implement just the user interface and with the image loading/saving functionalities. After getting
the basics working, we'll bring in our Zig-powered image filter.

## Creating the app

We begin by initializing the project:

```sh
mkdir filter
cd filter
npm init -y
npm install node-zigar
mkdir src img zig
```

Then we add `index.html` to the `src` directory:

```html
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Image filter</title>
    <link rel="stylesheet" href="index.css">
  </head>
  <body>
    <div class="App">
      <input id="fileOpen" type="file" class="hidden" accept="image/*">
      <input id="fileSave" type="file" class="hidden" accept="image/*" nwsaveas>
      <div class="contents">
        <div class="pane align-right">
          <canvas id="srcCanvas"></canvas>
        </div>
        <div class="pane align-left">
          <canvas id="dstCanvas"></canvas>
          <div class="controls">
            Intensity: <input id="intensity" type="range" min="0" max="1" step="0.0001" value="0.3">
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
```

Basically, we have two
[HTML canvases](https://developer.mozilla.org/en-US/docs/Web/API/HTMLCanvasElement) in our app,
one for displaying the original image and the other the outcome. There's also a range input
for controlling the intensity of the filter's effect. The two hidden file inputs give us a way to
open the file open/save dialog boxes when the user chooses these options in the app menu.

Save the app code to `index.js`:
```js
const { writeFile } = require('fs/promises');
const { resolve } = require('path');
const { pathToFileURL } = require('url');

const isMac = process.platform === 'darwin'

nw.Window.open('./src/index.html', { width: 800, height: 600, x: 10, y: 10 }, (browser) => {
  // handle menu click
  const onOpenClick = () => {
    const { window: { document } } = browser;
    document.getElementById('fileOpen').click();
  };
  const onSaveClick = () => {
    const { window: { document } } = browser;
    document.getElementById('fileSave').click();
  };
  const onCloseClick = () => {
    browser.close();
  };
  // create menu bar
  const menuBar = new nw.Menu({ type: 'menubar' });
  const fileMenu = new nw.Menu();
  fileMenu.append(new nw.MenuItem({ label: 'Open', click: onOpenClick }));
  fileMenu.append(new nw.MenuItem({ label: 'Save', click: onSaveClick }));
  fileMenu.append(new nw.MenuItem({ type: 'separator' }));
  fileMenu.append(new nw.MenuItem({ label: (isMac) ? 'Close' : 'Quit', click: onCloseClick }));
  menuBar.append(new nw.MenuItem({ label: 'File', submenu: fileMenu }));
  browser.menu = menuBar;

  browser.window.onload = async () => {
    // find page elements
    const { window: { document } } = browser;
    const fileOpen = document.getElementById('fileOpen');
    const fileSave = document.getElementById('fileSave');
    const srcCanvas = document.getElementById('srcCanvas');
    const dstCanvas = document.getElementById('dstCanvas');
    const intensity = document.getElementById('intensity');
    const params = { intensity: 0.3 };

    // attach event handlers
    fileOpen.onchange = async (evt) => {
      const { target: { files: [ file ] } } = evt;
      if (file) {
        await loadImage(file.path);
      }
    };
    fileSave.onchange = async (evt) => {
      const { target: { files: [ file ] } } = evt;
      if (file) {
        await saveImage(file.path, file.type);
        // clear value so onchange is fired again when the same file is selected
        evt.target.value = '';
      }
    };
    intensity.oninput = (evt) => {
      const { target: { value } } = evt;
      params.intensity = parseFloat(value);
      applyFilter();
    };

    // load sample image
    const path = resolve(__dirname, './img/sample.png');
    await loadImage(path);

    async function loadImage(path) {
      const url = pathToFileURL(path);
      const img = new Image;
      img.src = url;
      // img.decode() doesn't work for some reason
      await new Promise((resolve, reject) => {
        img.onload = resolve;
        img.onerror = reject;
      });
      const bitmap = await createImageBitmap(img);
      srcCanvas.width = bitmap.width;
      srcCanvas.height = bitmap.height;
      const ctx = srcCanvas.getContext('2d', { willReadFrequently: true });
      ctx.drawImage(bitmap, 0, 0);
      applyFilter();
    }

    function applyFilter() {
      const srcCTX = srcCanvas.getContext('2d', { willReadFrequently: true });
      const { width, height } = srcCanvas;
      const params = { intensity: parseFloat(intensity.value) };
      const srcImageData = srcCTX.getImageData(0, 0, width, height);
      const dstImageData = srcImageData;
      dstCanvas.width = width;
      dstCanvas.height = height;
      const dstCTX = dstCanvas.getContext('2d');
      dstCTX.putImageData(dstImageData, 0, 0);
    }

    async function saveImage(path, type) {
      const blob = await new Promise((resolve, reject) => {
        const callback = (result) => {
          if (result) {
            resolve(result);
          } else {
            reject(new Error('Unable to encode image'));
          }
        };
        dstCanvas.toBlob(callback, type)
      });
      const buffer = await blob.arrayBuffer();
      await writeFile(path, new DataView(buffer));
    }
  };
});
```

The code above should be largely self-explanatory if you've worked with HTML canvas before.

Replace the content of `index.css` with the following:
```css
:root {
  font-family: Inter, system-ui, Avenir, Helvetica, Arial, sans-serif;
  line-height: 1.5;
  font-weight: 400;

  color-scheme: light dark;
  color: rgba(255, 255, 255, 0.87);
  background-color: #242424;

  font-synthesis: none;
  text-rendering: optimizeLegibility;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  display: flex;
  flex-direction: column;
  place-items: center;
  min-width: 320px;
  min-height: 100vh;
}

#root {
  flex: 1 1 100%;
  width: 100%;
}

.App {
  display: flex;
  position: relative;
  flex-direction: column;
  width: 100%;
  height: 100%;
}

.App .nav {
  position: fixed;
  width: 100%;
  color: #000000;
  background-color: #999999;
  font-weight: bold;
  flex: 0 0 auto;
  padding: 2px 2px 1px 2px;
}

.App .nav .button {
  padding: 2px;
  cursor: pointer;
}

.App .nav .button:hover {
  color: #ffffff;
  background-color: #000000;
  padding: 2px 10px 2px 10px;
}

.App .contents {
  display: flex;
  width: 100%;
  margin-top: 1em;
}

.App .contents .pane {
  flex: 1 1 50%;
  padding: 5px 5px 5px 5px;
}

.App .contents .pane CANVAS {
  border: 1px dotted rgba(255, 255, 255, 0.10);
  max-width: 100%;
  max-height: 90vh;
}

.App .contents .pane .controls INPUT {
  vertical-align: middle;
  width: 50%;
}

@media screen and (max-width: 600px) {
  .App .contents {
    flex-direction: column;
  }

  .App .contents .pane {
    padding: 1px 2px 1px 2px;
  }

  .App .contents .pane .controls {
    padding-left: 4px;
  }
}

.hidden {
  position: absolute;
  visibility: hidden;
  z-index: -1;
}

.align-left {
  text-align: left;
}

.align-right {
  text-align: right;
}
```

We need to adjust `main` in `package.json`:

```json
  "main": "src/index.js",
```

We also need a sample image. Either download the following or choose one of your own:

![Sample image](https://raw.githubusercontent.com/chung-leong/zigar/main/node-zigar/demos/nw/filter/img/sample.png)

Save it in `img`.

Now we're ready to go:

```sh
[NW.js directory]/nw .
```

You should see something like this:

![Mint Linux](images/nw-filter-before.png)

Moving the slider won't do anything but image loading and saving should work.

Okay, we'll now put in the Zig-powered image filter. Download
[`sepia.zig`](https://github.com/chung-leong/zigar/blob/main/node-zigar/demos/nw/filter/zig/sepia.zig)
into the `zig` directory.

The code in question was translated from a
[Pixel Bender filter](https://github.com/chung-leong/pb2zig/blob/main/pb2zig/test/pbk-samples/sepia.pbk)
using [pb2zig](https://github.com/chung-leong/pb2zig#readme).
Consult the [intro page](Image-filter) for an explanation of how it works.

In `index.js`, add these require statements at the top:

```js
require('node-zigar/cjs');
const { createOutput } = require('../zig/sepia.zig');
```

Change `applyFilter()` so that uses the imported function to create the output image data:

```js
    function applyFilter() {
      const srcCTX = srcCanvas.getContext('2d', { willReadFrequently: true });
      const { width, height } = srcCanvas;
      const params = { intensity: parseFloat(intensity.value) };
      const srcImageData = srcCTX.getImageData(0, 0, width, height);
      const input = { src: srcImageData };
      const output = createOutput(width, height, input, params);
      const dstImageData = new ImageData(output.dst.data.clampedArray, width, height);
      dstCanvas.width = width;
      dstCanvas.height = height;
      const dstCTX = dstCanvas.getContext('2d');
      dstCTX.putImageData(dstImageData, 0, 0);
    }
```

The Zig function `createOutput()` has the follow declaration:

```zig
pub fn createOutput(
    allocator: std.mem.Allocator,
    width: u32,
    height: u32,
    input: Input,
    params: Parameters,
) !Output
```

`allocator` is automatically provided by Zigar. We get `width` and `height` from the source canvas.
`params` contains a single `f32`: `intensity`. We get that from the HTML range input/slider.

`Input` is a parameterized type:

```zig
pub const Input = KernelInput(u8, kernel);
```

Which expands to:

```zig
pub const Input = struct {
    src: Image(u8, 4, false);
};
```

Then further to:

```zig
pub const Input = struct {
    src: struct {
        pub const Pixel = @Vector(4, u8);
        pub const FPixel = @Vector(4, f32);
        pub const channels = 4;

        data: []const Pixel,
        width: u32,
        height: u32,
        colorSpace: ColorSpace = .srgb,
        offset: usize = 0,
    };
};
```

`Image` was purposely defined in a way so that it is compatible with the browser's
[ImageData](https://developer.mozilla.org/en-US/docs/Web/API/ImageData#instance_properties). Its
`data` field is `[]const @Vector(4, u8)`, a slice pointer that accepts a `Uint8ClampedArray`
as target without casting. We can therefore simply pass `{ src: source }` to `createOutput` as
`input`.

Like `Input`, `Output` is a parameterized type. It too can potentially contain multiple images. In
this case (and most cases), there's only one:

```zig
pub const Output = struct {
    dst: {
        pub const Pixel = @Vector(4, u8);
        pub const FPixel = @Vector(4, f32);
        pub const channels = 4;

        data: []Pixel,
        width: u32,
        height: u32,
        colorSpace: ColorSpace = .srgb,
        offset: usize = 0,
    },
};
```

`dst.data` points to memory allocated from `allocator`. Array objects holding numbers in Zigar have
the property `typedArray`, which provides a matching
[`TypedArray`](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/TypedArray)
view of their data. When it is a `Uint8Array`, the object will also have the property
`clampedArray`, which yields a `Uint8ClampedArray`. We use that to construct an `ImageData` object:

```js
      const dstImageData = new ImageData(output.dst.data.clampedArray, width, height);
```

When you start the app again, a message will appear informing you that the Node-API
addon and the module "sepia" are being built. After a minute or so you should see this:

![Mint Linux](images/nw-filter-after.png)

## Asynchronous processing

The function `createOutput()` is synchronous. While it processes an image, it blocks Node.js's message
loop. This is generally undesirable. What we want to do instead is process the image in a separate
thread.

We'll first replace our import statement in `index.js`:

```js
const { createOutput } = require(`../zig/sepia.zig`);
```

with the following:

```js
const { createOutputAsync, startThreadPool } = require('../zig/sepia.zig');
```

We'll also need `availableParallelism()`:

```js
const { availableParallelism } = require('os');
```

At the top level, we create the thread pool:

```js
startThreadPool(availableParallelism());
```

Then in `applyFilter()`, we call `createOutputAsync()` instead of `createOutput()`:

```js
    async function applyFilter() {
      const srcCTX = srcCanvas.getContext('2d', { willReadFrequently: true });
      const { width, height } = srcCanvas;
      const params = { intensity: parseFloat(intensity.value) };
      const srcImageData = srcCTX.getImageData(0, 0, width, height);
      const input = { src: srcImageData };
      const output = await createOutputAsync(width, height, input, params);
      const dstImageData = new ImageData(output.dst.data.clampedArray, width, height);
      dstCanvas.width = width;
      dstCanvas.height = height;
      const dstCTX = dstCanvas.getContext('2d');
      dstCTX.putImageData(dstImageData, 0, 0);
    }
```

When you start up the app again, it'll seem to work correctly. As implemented though, there's a
serious flaw. Because Node.js's message loop is no longer blocked, many invocations of
`createOutputAsync()` can be initiated while a previous call is still in progress. Each of these
would take up a certain amount of memory. With a large image and large amount of mouse movement
you can cause the app to run out of system memory and crash.

We need additional logic that ensures only the most recent settings received from the UI get worked
on. Any unfinished work triggered by prior changes should simply be abandoned.

Add the following code to the bottom of `index.js`:

```js
class AbortManager {
  currentOp = null;

  async call(cb) {
    const controller = new AbortController;
    const { signal } = controller;
    const prevOp = this.currentOp;
    const thisOp = this.currentOp = { controller, promise: null };
    if (prevOp) {
      // abort previous call and wait for promise rejection
      prevOp.controller.abort();
      await prevOp.promise?.catch(() => {});
    }
    if (signal.aborted) {
      // throw error now if the operation was aborted,
      // before the function is even called
      throw new Error('Aborted');
    }
    const result = await (this.currentOp.promise = cb?.(signal));
    if (thisOp === this.currentOp) {
      this.currentOp = null;
    }
    return result;
  }

  async stop() {
    return this.call(null);
  }
}
const am = new AbortManager();
```

The above above creates an
[AbortController](https://developer.mozilla.org/en-US/docs/Web/API/AbortController) and
passes its signal to the callback function. It expects a promise as return value. If
this promise fails to resolve before `call()` is invoked again, then we abort it and
await its rejection.

Change the IPC handler such that the invocation of `createOutputAsync()` is done through the
abort manager:

```js
    async function applyFilter() {
      try {
        const srcCTX = srcCanvas.getContext('2d', { willReadFrequently: true });
        const { width, height } = srcCanvas;
        const params = { intensity: parseFloat(intensity.value) };
        const srcImageData = srcCTX.getImageData(0, 0, width, height);
        const input = { src: srcImageData };
        const output = await am.call(signal => createOutputAsync(width, height, input, params, { signal }));
        const dstImageData = new ImageData(output.dst.data.clampedArray, width, height);
        dstCanvas.width = width;
        dstCanvas.height = height;
        const dstCTX = dstCanvas.getContext('2d');
        dstCTX.putImageData(dstImageData, 0, 0);
      } catch (err) {
        if (err.message !== 'Aborted') {
          process.stderr.write(err.message);
        }
      }
    }
```

We need to put everything in a try/catch, as `createOutputAsync()` would throw an `Abort` error
when a call gets aborted.

With this mechanism in place preventing excessive calls, the app is no longer at risk of crashing.

Now, let us our Zig code. We'll start with `startThreadPool()`:

```zig
pub fn startThreadPool(count: u32) !void {
    start_count += 1;
    if (start_count == 1) {
        const allocator = zigar.mem.getDefaultAllocator();
        try zigar.thread.use(true);
        try job_queue.init(allocator);
        if (count > 1) {
            try thread_pool.init(.{ .n_jobs = count, .allocator = allocator });
        }
        thread_count = count;
    }
}
```

`zigar.thread.use(true)` turns on multithreading support.

`job_queue` is a struct containing a thread and non-blocking queue. It has the following
declaration:

```zig
var job_queue: JobQueue(.{
    .create = createOutputInThreads,
    .stop = stopThreadPoolInThread,
}) = undefined;
```

The queue stores requests for function invocation and runs them one at a time in a separate
thread. In this case we have two functions: `createOutputInThreads` and `stopThreadPoolInThread`.
The former is invoked when we call `createOutputAsync()`:

```zig
pub fn createOutputAsync(allocator: Allocator, promise: Promise, signal: AbortSignal, width: u32, height: u32, input: Input, params: Parameters) !void {
    if (thread_count == 0) {
        return OutputError.NoThreadsAvailable;
    }
    return job_queue.push(.create, .{ allocator, promise, signal, width, height, input, params });
}
```

`Allocator`, `Promise`, and `AbortSignal` are special parameters that Zigar automatically provides.
On the JavaScript side, the function has only four required parameters. It will also accept a fifth
parameter: `options`, which may contain an alternate allocator, a callback function, and an
[abort signal](https://developer.mozilla.org/en-US/docs/Web/API/AbortSignal).

In `createOutputInThreads()`, the first thing we do is allocating memory for the output struct:

```zig
    var output: Output = undefined;
    const fields = std.meta.fields(Output);
    inline for (fields, 0..) |field, i| {
        const ImageT = @TypeOf(@field(output, field.name));
        const data = allocator.alloc(ImageT.Pixel, width * height) catch {
            inline for (0..i) |j| {
                allocator.free(@field(output, fields[j].name).data);
            }
            promise.resolve(OutputError.OutOfMemory);
            return;
        };
        @field(output, field.name) = .{
            .data = data,
            .width = width,
            .height = height,
        };
    }
```

Then we divide the image into slices and process them across multiple threads:

```zig
    const scanlines: u32 = if (thread_count > 0) height / thread_count else 0;
    if (thread_count > 1 and scanlines > 0) {
        const child_count: u32 = thread_count - 1;
        var wg: std.Thread.WaitGroup = .{};
        var thread_num: u32 = 0;
        while (thread_num < child_count) : (thread_num += 1) {
            thread_pool.spawnWg(&wg, processSlice, .{
                signal,
                width,
                scanlines * thread_num,
                scanlines,
                input,
                output,
                params,
            });
        }
        const remaining_start = scanlines * child_count;
        const remaining_count = height - remaining_start;
        processSlice(signal, width, remaining_start, remaining_count, input, output, params);
        wg.wait();
    } else {
        processSlice(signal, width, 0, height, input, output, params);
    }
```

When that's done, we check the abort signal. Depending on its status `promise.resolve()`
will receive either the output struct or an error:

```zig
    if (signal.off()) {
        promise.resolve(output);
    } else {
        inline for (std.meta.fields(Output)) |field| {
            allocator.free(@field(output, field.name).data);
        }
        promise.resolve(OutputError.Aborted);
    }
```

The promise object on the JavaScript side will then be either fulfilled or rejected.

Finally, let us look at `processSlice()`:

```zig
fn processSlice(signal: AbortSignal, width: u32, start: u32, count: u32, input: Input, output: Output, params: Parameters) void {
    var instance = kernel.create(input, output, params);
    if (@hasDecl(@TypeOf(instance), "evaluateDependents")) {
        instance.evaluateDependents();
    }
    const end = start + count;
    instance.outputCoord[1] = start;
    while (instance.outputCoord[1] < end) : (instance.outputCoord[1] += 1) {
        instance.outputCoord[0] = 0;
        while (instance.outputCoord[0] < width) : (instance.outputCoord[0] += 1) {
            instance.evaluatePixel();
            if (signal.on()) return;
        }
    }
}
```

The logic here is pretty straight forward. We initialize an instance of the kernel then loop
through all coordinate pairs, running `evaluatePixel()` for each of them. After each iteration
the abort signal to see if termination has been requested.

## Configuring the app for deployment

We're going to follow the same steps as described in the
[hello world tutorial](Hello-world-(NW.js)). First, we'll alter the require statement so
it references a node-zigar module instead of a Zig file:

```js
const { createOutput } = require('../lib/sepia.zigar');
```

Then we add `node-zigar.config.json` to the app's root directory:

```json
{
  "optimize": "ReleaseFast",
  "sourceFiles": {
    "lib/sha1.zigar": "zig/sepia.zig"
  },
  "targets": [
    { "platform": "win32", "arch": "x64" },
    { "platform": "win32", "arch": "arm64" },
    { "platform": "win32", "arch": "ia32" },
    { "platform": "linux", "arch": "x64" },
    { "platform": "linux", "arch": "arm64" },
    { "platform": "darwin", "arch": "x64" },
    { "platform": "darwin", "arch": "arm64" }
  ]
}
```

We build the library files:

```sh
npx node-zigar build
```

The app can now be packaged for distribution.

## Source dode

You can find the complete source code for this example
[here](../tree/main/node-zigar/demos/nw/filter).

## Conclusion

One of the key advantages that NW.js has over Electron is how UI code and "backend" code
are housed in the same thread. There's is no need to transfer data from one side to another.
This makes this example significantly simpler than the
[Electron counterpart](Image-filter-(Electron)). Deployment of Electron apps is far easier
though. Overall, it might still be a more attractive platform.

The image filter employed for this example is very rudimentary. Check out
[pb2zig](https://github.com/chung-leong/pb2zig#readme)'s project page to see more advanced code.

That's it for now. I hope this tutorial is enough to get you started with using Zigar.

---
[Additional examples](Additional-examples).
