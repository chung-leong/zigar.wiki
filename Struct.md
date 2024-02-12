A struct defined in Zig can be instantiated like regular objects in JavaScript. The constructor expects an object containing initial values for each of its fields. Initializers can be omitted for those with default values.

```zig
pub const User = struct {
    id: u64,
    name: []const u8,
    email: []const u8,
    age: ?u32 = null,
    popularity: i64 = -1,
};
```
```js
import { User } from './struct-example-1.zig';

const user = new User({
    id: 1234n,
    name: "Bigus Dickus",
    email: "madeupname12@rome.gov.it",
});
console.log(user.id);
console.log(user.name.string);
console.log(user.email);
console.log(user.age);
console.log(user.popularity);
```
```
1234n
Bigus Dickus
madeupname12@rome.gov.it
null
-1n
```