JavaScript | [PHP](Option-‣-sourceFiles-ᴾᴴᴾ)

---
An object mapping Zigar modules to their source files. Superceded by [modules](Option-‣-modules).

**Example:**

```json
  "sourceFiles": {
    "lib/md5.zigar": "src/md5.zig",
    "lib/sha1.zigar": "src/sha1.zig"
  },
```

The above is equivalent to the following:

```json
  "modules": {
    "lib/md5.zigar": {
      "source": "src/md5.zig"
    },
    "lib/sha1.zigar": {
      "source": "src/sha1.zig"
    }
  },
```
