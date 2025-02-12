**Arguments:**

* `T: type` - Payload type.

**Struct fields:**

* `ptr`: `?*anyopaque`
* `callback`: `*const fn (?*anyopaque, T) void`

**Constants:**

* `payload` = `T`

**Functions:**

* [`init(ptr, cb)`](zigar.function.Promise(T).init(ptr,-cb))
* [`partition(self, allocator, count)`](zigar.function.Promise(T).partition(self,-allocator,-count))
* [`resolve(self, value)`](zigar.function.Promise(T).resolve(self,-value))
