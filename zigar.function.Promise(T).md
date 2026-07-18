JavaScript | [PHP](zigar.function.Promise(T)-ᴾᴴᴾ)

---
Define a [promise type](Promise) that will act as an interface to a JavaScript promise object. 
Typically, `T` is going to be an [error union](Type-‣-Error-union). When `resolve()` is called 
with a value, then the promise will be fulfilled with that value on the JavaScript side. When the 
function is given an error instead, then a rejection occurs.

**Usage**


**Arguments:**

* `T`: `type`  
   Payload of the promise--i.e. what is returned asynchronously.

**Struct fields:**

* `ptr`: `?*anyopaque`
* `callback`: `*const fn (?*anyopaque, T) void`

**Constants:**

* `payload` = `T`

**Functions:**

* [any(self)](zigar.function.Promise(T).any(self))
* [init(ptr, cb)](zigar.function.Promise(T).init(ptr,-cb))
* [partition(self, allocator, count)](zigar.function.Promise(T).partition(self,-allocator,-count))
* [resolve(self, value)](zigar.function.Promise(T).resolve(self,-value))

---
[Promise](Interface-struct-‣-Promise)
