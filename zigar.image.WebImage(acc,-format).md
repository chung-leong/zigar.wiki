JavaScript | [PHP](zigar.image.GdImage(acc)-ᴾᴴᴾ)

---

**Arguments:**

* `acc`: `zigar.image.Access`
* `format`: `zigar.image.PixelFormat`

**Struct fields:**

* `data`: `[]const Pixel`|`[]Pixel`
* `width`: `u32`
* `height`: `u32`
* `colorSpace`: `enum { srgb, @"display-p3" }`

**Constants:**

* `pixel_format` = `format`
* `Pixel` = `[4]u8`

**Functions:**

* [getHeight(self)](zigar.image.WebImage(acc,-format).getHeight(self))
* [getHeightAsFloat(self)](zigar.image.WebImage(acc,-format).getHeightAsFloat(self))
* [getPixel(self, T, x, y)](zigar.image.WebImage(acc,-format).getPixel(self,-T,-x,-y))
* [getWidth(self)](zigar.image.WebImage(acc,-format).getWidth(self))
* [getWidthAsFloat(self)](zigar.image.WebImage(acc,-format).getWidthAsFloat(self))
* [sampleLinear(self, T, coord)](zigar.image.WebImage(acc,-format).sampleLinear(self,-T,-coord))
* [sampleNearest(self, T, coord)](zigar.image.WebImage(acc,-format).sampleNearest(self,-T,-coord))
* [setPixel(self, T, x, y, pixel)](zigar.image.WebImage(acc,-format).setPixel(self,-T,-x,-y,-pixel))
