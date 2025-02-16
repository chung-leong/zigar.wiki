Define a [promise type](Promise) compatible with `function`. If the function has an argument that 
is a `Promise`, that particular promise type is returned. Otherwise a promise of the its return 
value is returned (i.e. `Promise(@typeInfo(@TypeOf(function)).@fn.return_type.?)`).

**Usage**

```zig
const zigar = @import("zigar");

fn test1() !i32 {
    return 1234;
}

fn test2(promise: zigar.function.Promise(bool)) void {
    promise.resolve(true);
}

pub fn returnI32(promise: zigar.function.PromiseOf(test1)) void {
    promise.resolve(test1());    
}

pub fn returnBool(promise: zigar.function.PromiseOf(test2)) void {
    test2(promise);    
}
```
```js
import { returnI32, returnBool } from './promise-example-7.zig';

console.log(await returnI32());
console.log(await returnBool());
```
```
1234
true
```

**Arguments:**

* `function`: `anytype`  
   A function or a function type. The return value is going to be the promise's payload.

**Return value:**

* [`Promise(T)`](zigar.function.Promise(T).md)
