[JavaScript](Multithreading) | PHP

---
PHP is single-threaded. The event loop runs in what we refer to as the main thread. In the 
browser, the main thread is also responsible for the user interface.

Zig functions, run in the main thread when imported into PHP. You can spawn addition threads using
[std.Thread.spawn()](https://ziglang.org/documentation/0.15.2/std/#std.Thread.spawn) to avoid
blocking the main thread.

When a Zig thread invokes a PHP function (through a function pointer), it posts a call 
request in the PHP event queue then sleeps until the event loop gets around to processing 
it. The thread calls 
[std.Thread.Futex.wait()](https://ziglang.org/documentation/0.15.2/std/#std.Thread.Futex.wait)
and is later awakened by a call to 
[std.Thread.Futex.wake()](https://ziglang.org/documentation/0.15.2/std/#std.Thread.Futex.wake)
in the main thread made from PHP. 

Before any call to PHP, the event queue needs to be made accessible for other threads. This
is accomplished by calling [zigar.thread.use()](zigar.thread.use()). 

While the hook is in place the event loop will not shutdown where the event queue becomes empty, 
since at any time new events could be added. To allow for graceful exit the threadsafe hook must 
be removed. You do this by calling [zigar.thread.end()](zigar.thread.end()). 

