JavaScript | [PHP](zigar.function.Generator(T,-allocating)-ᴾᴴᴾ)

---
Define a [generator type](Interface-struct-‣-Generator) that will act as an interface to a 
JavaScript async generator object. When `yield()` is called with a value, the generate returns a
value on the JavaScript side. When the function is given an error instead, then the generator 
throws.

**Arguments:**

* `T`: `type`  
  Payload type. Must be an [optional](Type-‣-Optional) type.
* `allocating`: `bool`
  Whether an allocator should be attached to the generator. 

**Struct fields:**

* `allocator`: `std.mem.Allocator`
  Source of memory for generated items. Each time `yield()` is called, previously
  allocated memory get released. It's present only if `allocating` is true.
* `ptr`: `?*anyopaque`  
  Optional opaque pointer that gets passed to `callback`. Default to `null`.
* `callback` `*const fn (?*anyopaque, T) void`  
  Pointer to callback function that's called by `yield()`.

**Constants:**

* `payload` = `T`

**Functions:**

* [any(self)](zigar.function.Generator(T,-allocating).any(self))
* [end(self)](zigar.function.Generator(T,-allocating).end(self))
* [init(ptr, cb)](zigar.function.Generator(T,-allocating).init(ptr,-cb))
* [pipe(self, iterator)](zigar.function.Generator(T,-allocating).pipe(self,-iterator))
* [yield(self, value)](zigar.function.Generator(T,-allocating).yield(self,-value))

---
[Generator](Interface-struct-‣-Generator)