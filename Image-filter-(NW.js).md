## Creating the app

First, we'll create the basic skeleton:

```sh
mkdir filter
cd filter
npm init -y
npm install node-zigar
mkdir src zig
```

Create `index.html`:

```html
<!DOCTYPE html>
<html>
<head>
  <title>SHA-1 Digest</title>
</head>
<body>
  <div className="App">
    <div className="nav">
      <span className="button" onClick={onOpenClick}>Open</span>
      <input ref={fileInputRef} type="file" accept="image/*" onChange={onFileChange}/>
    </div>
    <div className="contents">
      <div className="pane">
        <canvas ref={srcCanvasRef}></canvas>
      </div>
      <div className="pane">
        <canvas ref={dstCanvasRef}></canvas>
        <div className="controls">
          Intensity: <input type="range" min={0} max={1} step={0.025} value={intensity} onChange={onRangeChange}/>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
```
