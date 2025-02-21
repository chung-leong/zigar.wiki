When enabled, Node's `readFile()` will be used to Load the WASM file when the code is used in
Node.js. `fetch()` will still be used in the browser.

When [multithreaded](Option:-multithreaded) is `true`, Node's 
[Worker Threads module](https://nodejs.org/api/worker_threads.html) will be used in lieu of 
Web workers. 

**Default:**

`false`
