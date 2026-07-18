JavaScript | [PHP](Meta-type-‣-Plain-object-ᴾᴴᴾ)

---
The **plain object** meta type indicates that a Zig type should become a JavaScript object (in the 
case of [struct](Type-‣-Struct-ᴾᴴᴾ) and [union](Type-‣-Union-ᴾᴴᴾ)) or array (in the case of 
[array](Type-‣-Array-ᴾᴴᴾ) and [slice pointer](Type-‣-Pointer)). It's assigned using the following 
functions:

* [isDeclPlain(T, name)](Meta-type-‣-isDeclPlain(T,-name))
* [isFieldPlain(T, name)](Meta-type-‣-isFieldPlain(T,-name))
* [isArgumentPlain(T, arg_index)](Meta-type-‣-isArgumentPlain(T,-arg_index))

---
[Meta types](Meta-types-ᴾᴴᴾ)