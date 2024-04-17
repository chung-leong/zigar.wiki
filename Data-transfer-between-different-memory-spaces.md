JavaScript uses 
[garbage collection](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Memory_management#garbage_collection)
to manage object lifetime. In the process, the language engine would at times need to move data from one 
location to another location. For example, after an object has survived multiple sweeps, the 
[V8 engine](https://v8.dev/blog/orinoco-parallel-scavenger) would relocate it from the 
"young generation" heap to the "old generation" heap, which less frequently gc'ed.