[JavaScript](zigar.image.WebImage(acc,-format).sampleNearest(self,-T,-coord)-ᴾᴴᴾ) | PHP

---

Sampling the image at the given coordination using the nearest-neighbor method.

`T` must be a floating point vector. Its length indicates the desired number of channels. 

**Arguments:**

* `self`: `@This()`
* `T`: `@Vector(4|3|2|1, f16|f32|f64)`
* `coord`: `@Vector(2, f16|f32|f64)`

**Return value:**

* `T`

---
[GdImage(acc)](zigar.image.GdImage(acc)-ᴾᴴᴾ) |
[sampleNearest(self, T, coord)](zigar.image.GdImage(acc).sampleNearest(self,-T,-coord)-ᴾᴴᴾ)
