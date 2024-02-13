An error union holds either a value or an error. In normal usage you'll not encounter a standalone error union object. Upon access it would be resolved automatically, either producing the expected value or causing an error to be thrown. 

```zig
const MathError = error{ NegativeNumber };
pub fn sqrt(number: f64) MathError!f64 {
    if (number < 0) {
        return MathError.NegativeNumber;
    }
    return @sqrt(number);
}
```
```js
import { sqrt } from './error-union-example-1.zig';

try {
    console.log(`sqrt(36) = ${sqrt(36)}`};
    console.log(`sqrt(-36) = ${sqrt(-36)}`};
} catch (err) {
    console.log(err.message);
}
```
```
sqrt(36) = 6
Negative number
```
