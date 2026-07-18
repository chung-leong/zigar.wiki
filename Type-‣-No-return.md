JavaScript | [PHP](Type-‣-No-return-ᴾᴴᴾ)

---
**noreturn** is not a real type in Zig, as it's logically impossible to create an actual instance.
It is used to indicate that a function never returns.
[std.process.exit()](https://ziglang.org/documentation/0.15.2/std/#std.process.exit) for example:

```zig
const std = @import("std");

pub const exit = std.process.exit;
```
```js
import { exit } from './noreturn-example-1.zig';

exit(0);
```

When the above code is used in Node.js, calling `exit()` would terminate the program. When it's
used in the browser, nothing happens if the exit code is zero. An error is thrown if the exit code
is not zero.

---
[Types](Types)