[JavaScript](Type-‣-Optional) | PHP

---
In Zig, **optional** is a data type for holding values that are sometimes absent. When using Zigar,
you generally won't encounter standalone optional objects. Upon access they're automatically 
resolved to their assigned values or `null`.

```zig
pub fn findIndex(haystack: []const u8, needle: [1]u8) ?usize {
    var index: usize = 0;
    while (index < haystack.len) : (index += 1) {
        if (haystack[index] == needle[0]) {
            return index;
        }
    }
    return null;
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/optional-example-1.zig');

$text = 'Hello world';
debug_zval_dump($m->findIndex($text, 'w'));
debug_zval_dump($m->findIndex($text, 'z'));
```
```
int(6)
NULL
```

---
[Types](Types-ᴾᴴᴾ)