JavaScript | ~~PHP~~

---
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
[sepia.zig](https://github.com/chung-leong/zigar/blob/main/node-zigar/demos/nw/filter/zig/sepia.zig)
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
      const dstImageData = new ImageData(output.dst.data, width, height);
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

`dst.data` points to memory allocated from `allocator`. Normally, the field would be represented by
a [Zigar object](Zig-data-structures-in-JavaScript) on the JavaScript side. In `sepia.zig` however,
there's a [meta-type](Meta-types) declaration that changes this:

```zig
pub const @"meta(zigar)" = struct {
    pub fn isFieldClampedArray(comptime T: type, comptime name: std.meta.FieldEnum(T)) bool {
        if (@hasDecl(T, "Pixel")) {
            // make field `data` clamped array if output pixel type is u8
            if (@typeInfo(T.Pixel).vector.child == u8) {
                return name == .data;
            }
        }
        return false;
    }

    pub fn isFieldTypedArray(comptime T: type, comptime name: std.meta.FieldEnum(T)) bool {
        if (@hasDecl(T, "Pixel")) {
            // make field `data` typed array (if pixel value is not u8)
            return name == .data;
        }
        return false;
    }

    pub fn isDeclPlain(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
        // make return value plain objects
        return true;
    }
};
```

During the export process, when Zigar encounters a field consisting of `u8`'s, it'll call 
`isFieldClampedArray()` to see if you want it to be an 
[Uint8ClampedArray](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Uint8ClampedArray).
If the function does not exist or returns false, it'll try `isFieldTypedArray()` next, which
would make the field a regular
[Uint8Array](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Uint8Array).

Meanwhile, `isDeclPlain()` makes the output of all export functions plain JavaScript objects. The 
end result is that we get something like this from `createOutput()`:

```js
{
  dst: {
    data: Uint8ClampedArray(60000) [ ... ],
    width: 150,
    height: 100,
    colorSpace: 'srgb'
  }
}
```

Without this metadata we would need to do this:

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

The function `createOutput()` is synchronous. When it's processing an image, it blocks Bun's 
event loop. This is generally undesirable. What we want to do instead is process the image in a 
separate thread.

We'll first replace our import statement:

```js
const { createOutput } = require(`../zig/${filter}.zig`);
```

with the following:

```js
const { createOutputAsync, startThreadPool } = require(`../zig/${filter}.zig`);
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
class AsyncTaskManager {
  activeTask = null;

  async call(cb) {
    const controller = (cb?.length > 0) ? new AbortController : null;
    const promise = this.perform(cb, controller?.signal);
    const thisTask = this.activeTask = { controller, promise };
    try {
      return await thisTask.promise;
    } finally {
      if (thisTask === this.activeTask) {
        this.activeTask = null;
      }
    }
  }

  async perform(cb, signal) {
    if (this.activeTask) {
      this.activeTask.controller?.abort();
      await this.activeTask.promise?.catch(() => {});
      if (signal?.aborted) {
        // throw error now if the operation was aborted before the function is even called
        throw new Error('Aborted');
      }
    }
    return cb?.(signal);
  }
}
const atm = new AsyncTaskManager();
```

The above above creates an
[AbortController](https://developer.mozilla.org/en-US/docs/Web/API/AbortController) and
passes its signal to the callback function. It expects a promise as return value. If
this promise fails to resolve before `call()` is invoked again, then we abort it and
await its rejection.

Change the IPC handler such that the invocation of `createOutputAsync()` is done through the
async task manager:

```js
    async function applyFilter() {
      try {
        const srcCTX = srcCanvas.getContext('2d', { willReadFrequently: true });
        const { width, height } = srcCanvas;
        const params = { intensity: parseFloat(intensity.value) };
        const srcImageData = srcCTX.getImageData(0, 0, width, height);
        const input = { src: srcImageData };
        const output = await atm.call(signal => createOutputAsync(width, height, input, params, { signal }));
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
    try work_queue.init(.{
        .allocator = internal_allocator,
        .stack_size = 65536,
        .n_jobs = count,
    });
}
```

`work_queue` is a struct containing a thread pool and non-blocking queue. It has the following
declaration:

```zig
var work_queue: WorkQueue(thread_ns) = .{};
```

The queue stores requests for function invocation and runs them in separate threads. `thread_ns` 
contains public functions that can be used. For this example we only have one:

```zig
const thread_ns = struct {
    pub fn processSlice(signal: AbortSignal, width: u32, start: u32, count: u32, input: Input, output: Output, params: Parameters) !Output {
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
                if (signal.on()) return error.Aborted;
            }
        }
        return output;
    }
};
```

The logic is pretty straight forward. We initialize an instance of the kernel then loop
through all coordinate pairs, running `evaluatePixel()` for each of them. After each iteration
we check the abort signal to see if termination has been requested.

`createOutputAsync()` pushes multiple `processSlice` call requests into the work queue to 
process an image in parellel. Let us first look at its arguments:

```zig
pub fn createOutputAsync(allocator: Allocator, promise: Promise, signal: AbortSignal, width: u32, height: u32, input: Input, params: Parameters) !void {
```

[Allocator](Interface-struct-‣-Allocator), [Promise](Interface-struct-‣-Promise), and 
[AbortSignal](Interface-struct-‣-Abort-signal) are special parameters that Zigar provides 
automatically. On the JavaScript side, the function has only four required arguments. It will also
accept a fifth argument: `options`, which may contain an alternate allocator, a callback function,
and an [abort signal](https://developer.mozilla.org/en-US/docs/Web/API/AbortSignal).

The function starts out by allocating memory for the output struct:

```zig
    var output: Output = undefined;
    // allocate memory for output image
    const fields = std.meta.fields(Output);
    var allocated: usize = 0;
    errdefer inline for (fields, 0..) |field, i| {
        if (i < allocated) {
            allocator.free(@field(output, field.name).data);
        }
    };
    inline for (fields) |field| {
        const ImageT = @TypeOf(@field(output, field.name));
        const data = try allocator.alloc(ImageT.Pixel, width * height);
        @field(output, field.name) = .{
            .data = data,
            .width = width,
            .height = height,
        };
        allocated += 1;
    }
```

Then it divides the image into multiple slices. It divides the given `Promise` struct as well:

```zig
    // add work units to queue
    const workers: u32 = @intCast(@max(1, work_queue.thread_count));
    const scanlines: u32 = height / workers;
    const slices: u32 = if (scanlines > 0) workers else 1;
    const multipart_promise = try promise.partition(internal_allocator, slices);
```

[partition()](zigar.function.Promise(T).partition(self,-allocator,-count)) creates a new promise
that fulfills the original promise when its `resolve()` method has been called a certain number of
times. It is used as the output argument for `work_queue.push()`:

```zig
    var slice_num: u32 = 0;
    while (slice_num < slices) : (slice_num += 1) {
        const start = scanlines * slice_num;
        const count = if (slice_num < slices - 1) scanlines else height - (scanlines * slice_num);
        try work_queue.push(thread_ns.processSlice, .{ signal, width, start, count, input, output, params }, multipart_promise);
    }
}
```

The first argument to `push()` is the function to be invoked. The second is a tuple containing 
arguments. The third is the output argument. The return value of `processSlice()`, either the 
`Output` struct or `error.Aborted`, will be fed to this promise's `resolve()` method. When the
last slice has been processed, the promise on the JavaScript side becomes fulfilled.

## Configuring the app for deployment

We're going to follow the same steps as described in the
[hello world tutorial](Hello-world-(NW.js)#configuring-the-app-for-deployment). First, we'll alter
the require statement so it references a node-zigar module instead of a Zig file:

```js
const { createOutputAsync, startThreadPool } = require(`../lib/${filter}.zigar`);
```

Then we add `node-zigar.config.json` to the app's root directory:

```json
{
  "optimize": "ReleaseFast",
  "modules": {
    "lib/sha1.zigar": {
      "source": "zig/sepia.zig"
    }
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
npx zigar build
```

The app can now be packaged for distribution.

## Source code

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
[Additional examples](Additional-examples)
