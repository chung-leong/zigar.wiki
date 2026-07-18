JavaScript | [PHP](Meta-type-‣-Clamped-array-ᴾᴴᴾ)

---
The **clamped array** meta type indicates that a Zig type should become a 
[Uint8ClampedArray](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Uint8ClampedArray)
on the JavaScript side. It's applicable to arrays, vectors, and slices of `u8`. It's assigned using
the following functions:

* [isDeclClampedArray(T, name)](Meta-type-‣-isDeclClampedArray(T,-name))
* [isFieldClampedArray(T, name)](Meta-type-‣-isFieldClampedArray(T,-name))
* [isArgumentClampedArray(T, arg_index)](Meta-type-‣-isArgumentClampedArray(T,-arg_index))

---
[Meta types](Meta-types)