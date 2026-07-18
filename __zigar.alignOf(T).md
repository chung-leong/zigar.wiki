JavaScript | [PHP](__zigar->alignOf(T)-ᴾᴴᴾ)

---
Return the alignment of a Zig data structure.

```zig
pub const Struct1 = struct {
    number1: i32,
    number2: i32,
};

pub const Struct2 = struct {
    number1: i64,
    number2: i64,
};
```
```js
import { __zigar, Struct1, Struct2 } from './special-exports-example-2.zig';
const { alignOf } = __zigar;

console.log(alignOf(Struct1));
console.log(alignOf(Struct2));
```
```
4
8
```

---
[Special exports: __zigar](Special-exports-__zigar)
