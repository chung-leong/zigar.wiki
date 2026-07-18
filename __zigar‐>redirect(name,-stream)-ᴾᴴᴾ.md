[JavaScript](__zigar‐>redirect(name,-stream)) | PHP

---
Redirect a standard stream to another stream.

**Possible values for `name`:**

* `stdin`
* `stdout`
* `stderr`
* `root`

**Usage:**

```zig
const c = @cImport({
    @cInclude("stdio.h");
});

pub fn scan() ?struct {
    first: i32,
    second: i32,
    third: f64,
} {
    var num1: i32 = undefined;
    var num2: i32 = undefined;
    var num3: f64 = undefined;
    if (c.scanf("%d, %d, %lf", &num1, &num2, &num3) != 3) return null;
    return .{ .first = num1, .second = num2, .third = num3 };
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/redirect-example-1.zig');

$strm = fopen('php://memory', "r+");
fwrite($strm, "1234, 4567, 3.1416\n");
rewind($strm);

$m->__zigar->redirect('stdin', $strm);
$result = $m->scan();
print_r($result);
```
```
S0 Object
(
    [first] => 1234
    [second] => 4567
    [third] => 3.1416
)
```
