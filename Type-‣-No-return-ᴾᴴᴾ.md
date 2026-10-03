[JavaScript](Type-‣-No-return) | PHP

---
**noreturn** is not a real type in Zig, as it's logically impossible to create an actual instance.
It is used to indicate that a function never returns.
[std.process.exit()](https://ziglang.org/documentation/0.17.0/std/#std.process.exit) for example:

```zig
const std = @import("std");

pub const exit = std.process.exit;
```
```php
<?php

$m = zigar_use(__DIR__ . '/noreturn-example-1.zig');

$m->exit(0);

```

---
[Types](Types-ᴾᴴᴾ)