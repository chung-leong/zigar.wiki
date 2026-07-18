JavaScript | [PHP](Type-‣-Undefined-ᴾᴴᴾ)

---
The literal **undefined** in Zig is represented as `undefined` in JavaScript. You will only 
encounter it if you explicitly export `undefined`.

```zig
pub const Undefined = undefined;
```
```js
import { undefined_value } from './undefined-example-1.zig';

console.log(undefined_value);
```
```
undefined
```

Assigning `undefined` to a variable would not yield `undefined` on the JavaScript side. 

```zig
pub var number: i32 = undefined;
```
```js
import module from './undefined-example-2.zig';

console.log(module.number);
```
```
0
```

As `@TypeOf(undefined)` is a comptime type, you can only put it into a [struct](Type-‣-Struct) if 
you make it a [comptime field](Comptime-fields):

```zig
pub const NumberAndUnknown = struct {
    number: i32,
    comptime unknown: @TypeOf(undefined) = undefined,
};
```
```js
import { NumberAndUnknown } from './undefined-example-3.zig';

const struct = new NumberAndUnknown({ number: 1234 });
console.log(struct.valueOf());
```
```
{ number: 1234, unknown: undefined }
```

It's different from [void](Type-‣-Void), which is a runtime type.

---
[Types](Types)