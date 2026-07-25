JavaScript | ~~PHP~~

---
This example demonstrates how to use the following Zig code to calculate the SHA-1 digest of a
file:

```zig
const std = @import("std");

pub fn sha1(bytes: []const u8) [std.crypto.hash.Sha1.digest_length * 2]u8 {
    var digest: [std.crypto.hash.Sha1.digest_length]u8 = undefined;
    std.crypto.hash.Sha1.hash(bytes, &digest, .{});
    return std.fmt.bytesToHex(digest, .lower);
}
```

Choose the ecosystem you're interested in:

* [Node](SHA1-digest-(Node))
* [Bun](SHA1-digest-(Bun))
* [Electron](SHA1-digest-(Electron))
* [NW.js](SHA1-digest-(NW.js))
* [Vite](SHA1-digest-(Vite))
* [Rollup](SHA1-digest-(Rollup))
* [Webpack](SHA1-digest-(webpack))

---
[Image processing example](Image-processing)
