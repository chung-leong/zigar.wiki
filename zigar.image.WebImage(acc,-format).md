JavaScript | [PHP](zigar.image.GdImage(acc)-ᴾᴴᴾ)

---
Parametric struct type designed to accept a JavaScript 
[ImageData](https://developer.mozilla.org/en-US/docs/Web/API/ImageData) object.

**Arguments:**

* `acc`: [Access](zigar.image.Access)
* `format`: [PixelFormat](zigar.image.PixelFormat)

**Struct fields:**

* `data`: `[]const Pixel`|`[]Pixel`
* `width`: `u32`
* `height`: `u32`
* `colorSpace`: `enum { srgb, @"display-p3" }`

**Constants:**

* `pixel_format` = `format`

**Functions:**

* [getHeight(self)](zigar.image.WebImage(acc,-format).getHeight(self))
* [getHeightAsFloat(self)](zigar.image.WebImage(acc,-format).getHeightAsFloat(self))
* [getPixel(self, T, x, y)](zigar.image.WebImage(acc,-format).getPixel(self,-T,-x,-y))
* [getWidth(self)](zigar.image.WebImage(acc,-format).getWidth(self))
* [getWidthAsFloat(self)](zigar.image.WebImage(acc,-format).getWidthAsFloat(self))
* [sampleLinear(self, T, coord)](zigar.image.WebImage(acc,-format).sampleLinear(self,-T,-coord))
* [sampleNearest(self, T, coord)](zigar.image.WebImage(acc,-format).sampleNearest(self,-T,-coord))
* [setPixel(self, T, x, y, pixel)](zigar.image.WebImage(acc,-format).setPixel(self,-T,-x,-y,-pixel))
