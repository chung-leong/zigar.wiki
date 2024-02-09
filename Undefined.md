The literal `undefined` in Zig is represented as `undefined` in JavaScript. You will only encounter it if you explicitly export `undefined`.

```zig
pub const Undefined = undefined;
```
```js
import { Undefined } from './undefined-example-1.zig';

console.log(Undefined);
```

