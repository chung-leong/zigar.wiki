The literal `undefined` in Zig is represented as `undefined` in JavaScript. You will only encounter it if you explicitly export `undefined`.

```zig
pub const Undefined = undefined;
```
```js
import { Undefined } from './undefined-example-1.zig';

console.log(Undefined);
```
```
undefined
```

Assigning `undefined` to a variable would not yield `undefined` on the JavaScript side. The variable will simply contain random data.

```zig
pub var number: i32 = undefined;
```
```js
import module from './undefined-example-2.zig';

console.log(module.number);
```
```
2863311530
```
