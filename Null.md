The literal **null** in Zig is represented as `null` in JavaScript. You will only encounter it if 
you explicitly export `null`.

```zig
pub const Null = null;
```
```js
import { Null } from './null-example-1.zig';

console.log(Null);
```
```
null
```
