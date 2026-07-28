[JavaScript](zigar.image.Any(acc)) | PHP

---
Parametric union type designed to accept either a JavaScript 
[ImageData](https://developer.mozilla.org/en-US/docs/Web/API/ImageData) or a 
PHP [GD image resource](https://www.php.net/manual/en/book.image.php).

Zigar will automatically select the correct field for the given input. You do not need to wrap
the resource handle in an array.

**Usage:**

```zig
const std = @import("std");

const zigar = @import("zigar");

pub fn greyscale(image: zigar.image.Any(.rw)) void {
    inline for (zigar.image.formats) |tag| {
        if (image == tag) {
            const in = image.getField(tag);
            const out = in;
            for (0..out.getHeight()) |y| {
                for (0..out.getWidth()) |x| {
                    const pixel = in.getPixel(@Vector(4, f32), x, y);
                    const value = (pixel[0] + pixel[1] + pixel[2]) / 3;
                    out.setPixel(@Vector(4, f32), x, y, .{ value, value, value, pixel[3] });
                }
            }
        }
    }
}
```
```php
$m = ZigImporter::load(__DIR__ . '/greyscale.zig');
$image = imagecreatefrompng('big-foot.png');
$m->greyscale($image);
imagepng($image, 'output.png');
```

**Union fields:**

* `gd`: [GdImage(acc)](zigar.image.GdImage(acc)-ᴾᴴᴾ)
* `web`: [WebImage(acc, .@"rgba-unorm8")](zigar.image.WebImage(acc,-format))
