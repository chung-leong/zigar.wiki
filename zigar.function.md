* [AbortSignal](#abortsignal)
* [Generator](#generatort)
* [GeneratorOf](#generatoroffunction)
* [Promise](#promiset)
* [PromiseOf](#promiseoffunction)
* [release](#releasefn_ptr)

## AbortSignal

**Struct fields:**

* `ptr`: `*const volatile i32`

**Functions:**

* [`on(self)`](zigar.AbortSignal.on(self))
* [`off(self)`](zigar.AbortSignal.off(self))

## Generator(T)

**Arguments:**

* `T`: `type`  
  Payload type. Must be an [`optional`](Optional) type.

**Struct fields:**

* `ptr`: `?*anyopaque`  
  Optional opaque pointer that gets passed to `callback`. Default to `null`.
* `callback` `*const fn (?*anyopaque, T) void`  
  Pointer to callback function that's called by `yield()`.

**Constants:**

* `payload` = `T`

**Functions:**

* [`init(ptr, cb)`](zigar.function.Generator(T).init(ptr,-cb))
* [`end(self)`](zigar.function.Generator(T).)
* [`pipe(self, arg)`](zigar.function.Generator(T).)
* [`yield(self, value)`](zigar.function.Generator(T).yield(self,-value))

## GeneratorOf(function)

**Arguments:**

* `function: anytype`  
  A function or a function type. 

## Promise(T)

**Arguments:**

* `T: type` - Payload type.

**Struct fields:**

* `ptr: ?*anyopaque = null`
* `callback: *const fn (?*anyopaque, T) void`

**Constants:**

* `payload = T`

**Functions:**

* `init(ptr: ?*const anyopaque, cb: anytype) @This()`
* `partition(self: @This(), allocator: std.mem.Allocator, count: usize) !@This()`
* `resolve(self: @This(), value: T) void`

## PromiseOf(function)

**Arguments:**

* `function: anytype` - Payload type.

## release(fn_ptr)

**Arguments:**

* `T: type` - Payload type.

**Return value:**

`void`

