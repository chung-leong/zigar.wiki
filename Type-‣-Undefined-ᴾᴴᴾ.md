[JavaScript](Type-‣-Undefined) | PHP

---
The literal **undefined** in Zig is represented as `null` in PHP. You will only 
encounter it if you explicitly export `undefined`.

```zig
pub const Undefined = undefined;
```
```php
<?php

$m = zigar_use(__DIR__ . '/undefined-example-1.zig');

debug_zval_dump($m->undefined_value);
```
```
NULL
```

Assigning `undefined` to a variable would not yield `undefined` on the JavaScript side. 

```zig
pub var number: i32 = undefined;
```
```php
<?php

$m = zigar_use(__DIR__ . '/undefined-example-2.zig');

debug_zval_dump($m->number);
```
```
int(0)
```

As `@TypeOf(undefined)` is a comptime type, you can only put it into a [struct](Type-‣-Struct-ᴾᴴᴾ) if 
you make it a [comptime field](Comptime-fields):

```zig
pub const NumberAndUnknown = struct {
    number: i32,
    comptime unknown: @TypeOf(undefined) = undefined,
};
```
```php
<?php

$m = zigar_use(__DIR__ . '/undefined-example-3.zig');

$struct = new $m->NumberAndUnknown(number: 1234);
print_r($struct);
```
```
NumberAndUnknown Object
(
    [number] => 1234
    [unknown] => 
)
```

It's different from [void](Type-‣-Void-ᴾᴴᴾ), which is a runtime type.

---
[Types](Types-ᴾᴴᴾ)