[JavaScript](Async-functions) | PHP

---
A Zig function becomes an async function on the PHP side when it accepts a 
[Promise](Interface-struct-‣-Promise-ᴾᴴᴾ) as an argument. Instead of being returned, the return value
will be passed to the promise struct’s [resolve()](zigar.function.Promise(T).resolve(self,-value))
method.

A [Generator](Interface-struct-‣-Generator-ᴾᴴᴾ) argument works in a similar manner. Its turns a Zig 
function into an async generator function on the PHP side. Instead of one value, multiple 
values are returned asynchronously to the caller through the struct's 
[yield()](zigar.function.Generator(T,-allocating).yield(self,-value)-ᴾᴴᴾ) method.

You can easily create async functions with the help of a work queue's 
[promisify](zigar.thread.WorkQueue(ns).promisify(self,-func)-ᴾᴴᴾ) and 
[asyncify](zigar.thread.WorkQueue(ns).asyncify(self,-func)-ᴾᴴᴾ) methods.

## No function "coloring"

Unlike in JavaScript, calling an async function in PHP does not require the use of a special 
keyword. Async functions work like regular functions. 

When [zigar.event_loop](Option-‣-recompile.md-ᴾᴴᴾ) is set to "temporary", a new 
[PHP fiber](https://www.php.net/manual/en/language.fibers.php) is spun up to handle redirected 
system calls and callback functions while the main fiber waits for the promise to resolve.

When it's set to "revolt", execution of the calling fiber is suspended, allowing 
[Revolt](https://revolt.run/) to schedule other active fibers to run.

---
[zigar.function.Promise](zigar.function.Promise(T)-ᴾᴴᴾ) | 
[zigar.function.Generator](zigar.function.Generator(T,-allocating)-ᴾᴴᴾ) |
[zigar.thread.WorkQueue](zigar.thread.WorkQueue(ns)-ᴾᴴᴾ)
