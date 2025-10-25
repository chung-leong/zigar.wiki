The **plain object** meta type indicates that a Zig type should become a JavaScript object (in the 
case of [struct](Type-‣-Struct) and [union](Type-‣-Union)) or array (in the case of 
[array](Type-‣-Array) and [slice pointer](Type-‣-Pointer)). It's assigned using the following 
functions:

* [isDeclPlain(T, name)](isDeclPlain(T,-name))
* [isFieldPlain(T, name)](isFieldPlain(T,-name))
* [isArgumentPlain(T, arg_index)](isArgumentPlain(T,-arg_index))

---
[Meta types](Meta-types)