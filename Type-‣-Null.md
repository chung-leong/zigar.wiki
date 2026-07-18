JavaScript | [PHP](Type-‣-Null-ᴾᴴᴾ)

---
The literal **null** in Zig is represented as `null` in JavaScript. You will only encounter it if 
you explicitly export `null`.

```zig
pub const null_value = null;
```
```js
import { null_value } from './null-example-1.zig';

console.log(null_value);
```
```
null
```

As `@TypeOf(null)` is a comptime type, you can only put it into a [struct](Type-‣-Struct) if you 
make it a [comptime field](Comptime-fields):

```zig
pub const NumberAndNothing = struct {
    number: i32,
    comptime nothing: @TypeOf(null) = null,
};
```
```js
import { NumberAndNothing } from './null-example-2.zig';

const struct = new NumberAndNothing({ number: 1234 });
console.log(struct.valueOf());
```
```
{ number: 1234, nothing: null }
```

---
[Types](Types)
