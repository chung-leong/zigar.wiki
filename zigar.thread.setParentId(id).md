Set the id of the thread where calls to JavaScript functions are directed. Use of this function 
is necessary only in situations where multiple JavaScript instances are using the name Zig 
module.

This function does nothing when the target platform is WebAssembly.

**Arguments:**

* `id`: [`std.Thread.Id`](https://ziglang.org/documentation/0.14.0/std/#std.Thread.Id)  
   Id of the thread where the JavaScript engine is running. Can be obtained by calling 
   [`std.Thread.getCurrentId()`](https://ziglang.org/documentation/0.14.0/std/#std.Thread.getCurrentId).

**Return value:**

`void`
