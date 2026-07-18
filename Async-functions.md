JavaScript | [PHP](Async-functions-ᴾᴴᴾ)

---
A Zig function becomes an async function on the JavaScript side when it accepts a 
[Promise](Interface-struct-‣-Promise) as an argument. Instead of being returned, the return value
will be passed to the promise struct’s [resolve()](zigar.function.Promise(T).resolve(self,-value))
method.

A [Generator](Interface-struct-‣-Generator) argument works in a similar manner. Its turns a Zig 
function into an async generator function on the JavaScript side. Instead of one value, multiple 
values are returned asynchronously to the caller through the struct's 
[yield()](zigar.function.Generator(T,-allocating).yield(self,-value)) method.

You can easily create async functions with the help of a work queue's 
[promisify](zigar.thread.WorkQueue(ns).promisify(self,-func)) and 
[asyncify](zigar.thread.WorkQueue(ns).asyncify(self,-func)) methods.

---
[zigar.function.Promise](zigar.function.Promise(T)) | 
[zigar.function.Generator](zigar.function.Generator(T,-allocating)) |
[zigar.thread.WorkQueue](zigar.thread.WorkQueue(ns))
