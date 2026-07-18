[JavaScript](Meta-type-‣-Plain-object) | PHP

---
The **plain object** meta type indicates that a Zig type should become a PHP `stdClass` object (in
the case of [struct](Type-‣-Struct-ᴾᴴᴾ) and [union](Type-‣-Union-ᴾᴴᴾ)) or array (in the case of 
[array](Type-‣-Array-ᴾᴴᴾ) and [slice pointer](Type-‣-Pointer-ᴾᴴᴾ)). It's assigned using the 
following functions:

* [isDeclPlain(T, name)](Meta-type-‣-isDeclPlain(T,-name)-ᴾᴴᴾ)
* [isFieldPlain(T, name)](Meta-type-‣-isFieldPlain(T,-name)-ᴾᴴᴾ)
* [isArgumentPlain(T, arg_index)](Meta-type-‣-isArgumentPlain(T,-arg_index)-ᴾᴴᴾ)

---
[Meta types](Meta-types-ᴾᴴᴾ)