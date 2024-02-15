Optional is a Zig data structure for holding values that are sometimes absent. When using Zigar, you generally won't encounter standalone optional objects. Upon access they're automatically resolved to their assigned values or `null`.

```zig
pub fn findIndex(haystack: []const u8, needle: u8) ?usize {
    var index: usize = 0;
    while (index < haystack.length) : (index += 1) {
        if (haystack[index] == needle) {
            return index;
        }
    }
}
```
```js
import { findIndex } from './optional-example-1.zig';

const text = "Hello world";
console.log(findIndex(text, 'w'));
console.log(findIndex(text, 'z'));
```
```
6
null
```
