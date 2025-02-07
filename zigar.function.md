* [AbortSignal](#abortsignal)
* [Generator](#generatort)
* [GeneratorOf](#generatoroffunction)
* [Promise](#promiset)
* [PromiseOf](#promiseoffunction)
* [release](#releasefn_ptr)

## AbortSignal

**Struct fields:**

* `ptr: *const volatile i32`{.zig}

**Functions:**

* `on(self: @This()) bool`{.zig}
* `off(self: @This()) bool`{.zig}

## Generator(T)

**Arguments:**

* `T: type` - Payload type. Must be an [`optional`](Optional) type.

**Struct fields:**

* `ptr: ?*anyopaque = null`
* `callback: *const fn (?*anyopaque, T) void`

**Constants:**

* `payload = T`

**Functions:**

* `init(ptr: ?*const anyopaque, cb: anytype) @This()`
* `end(self: @This()) void`
* `pipe(self: @This(), arg: anytype) void`
* `yield(self: @This(), value: T) bool`

## GeneratorOf(function)

**Arguments:**

* `function: anytype` - Payload type.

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

