JavaScript | ~~PHP~~

---
When [multithreaded](Option-‣-multithreaded) is set, there can only be 16 active instances of 
each type of function pointer. This limitation is due to the lack of shared 
[tables](https://developer.mozilla.org/en-US/docs/WebAssembly/Reference/JavaScript_interface/Table)
in WebAssembly 1.0. There's no means to increase the number of function references across all 
WebAssembly VMs.
