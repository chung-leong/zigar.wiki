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
