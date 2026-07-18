[JavaScript](zigar.function.Promise(T)) | PHP

---
Define a [promise type](Promise-ᴾᴴᴾ) that will act as an interface to a JavaScript promise object. 
Typically, `T` is going to be an [error union](Type-‣-Error-union-ᴾᴴᴾ). When `resolve()` is called 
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

* [any(self)](zigar.function.Promise(T).any(self)-ᴾᴴᴾ)
* [init(ptr, cb)](zigar.function.Promise(T).init(ptr,-cb)-ᴾᴴᴾ)
* [partition(self, allocator, count)](zigar.function.Promise(T).partition(self,-allocator,-count)-ᴾᴴᴾ)
* [resolve(self, value)](zigar.function.Promise(T).resolve(self,-value)-ᴾᴴᴾ)

---
[Promise](Interface-struct-‣-Promise-ᴾᴴᴾ)
