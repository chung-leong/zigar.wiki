[JavaScript](zigar.image.WebImage(acc,-format).setPixel(self,-T,-x,-y,-pixel)) | PHP

---

Set a pixel at the given location.

`T` must be a floating point vector. Its length indicates the desired number of channels. 

**Arguments:**

* `self`: `@This()`
* `T`: `@Vector(4|3|2|1, f16|f32|f64)`
* `x`: `usize`
* `y`: `usize`
* `pixel`: `T`

**Return value:**

* `void`

**Note:**

Calling this function when `acc = .ro` results in a panic. 

---
[GdImage(acc, format)](zigar.image.GdImage(acc)-ᴾᴴᴾ) |
[getPixel(self, T, x, y)](zigar.image.GdImage(acc).getPixel(self,-T,-x,-y)-ᴾᴴᴾ)
