An error union holds either a value or an error. In normal usage you'll not encounter a standalone error-union object. Upon access it would be resolved automatically, either producing the expected value or causing an error to be thrown. 

```zig
const MathError = error{NegativeNumber};
pub fn getSquareRoot(number: f64) MathError!f64 {
    if (number < 0) {
        return MathError.NegativeNumber;
    }
    return @sqrt(number);
}
```
```js
import { sqrt } from './error-union-example-1.zig';

try {
    console.log(`sqrt(36) = ${getSquareRoot(36)}`};
    console.log(`sqrt(-36) = ${getSquareRoot(-36)}`};
} catch (err) {
    console.log(err.message);
}
```
```
sqrt(36) = 6
Negative number
```

It's possible to have an array of error unions, each representing the outcome of an individual transaction.

```zig
const std = @import("std");

const MathError = error{NegativeNumber};

pub fn getSquareRoots(allocator: std.mem.Allocator, numbers: []const f64) ![]MathError!f64 {
    const results = try allocator.alloc(MathError!f64, numbers.len);
    for (numbers, results) |number, *result_ptr| {
        result_ptr.* = if (number >= 0) @sqrt(number) else MathError.NegativeNumber;
    }
    return results;
}
```
```js
import { getSquareRoots } from './error-union-example-2.zig';

const numbers = [ 1, 2, 3, -4, 5 ];
try {
    const sqrts = getSquareRoots(numbers);
    for (const [ index, sqrt ] of sqrts.entries()) {
        const number = numbers[index];
        console.log(`sqrt(${number}) = ${sqrt}`);
    }
} catch (err) {
    console.log(err.message);
}
```
```
sqrt(1) = 1
sqrt(2) = 1.4142135623730951
sqrt(3) = 1.7320508075688772
Negative number
```
The return type of `getSquareRoots()` might look a little odd, there being two exclamation marks. It is an error union of an array of error union. The outer error union captures potential out-of-memory error during allocation of the result array. The array entries capture errors of the individual square root operations. When we looped through the results, we managed through the first three results until the fourth one caused an exception.
