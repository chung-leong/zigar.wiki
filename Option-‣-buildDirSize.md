JavaScript | [PHP](Option-‣-build_dir_size-ᴾᴴᴾ)

---
Limit in bytes on the size of the parent directory holding temporary build directories. When 
exceeded, Zigar will start purging old files.

Culling of old files will also occur when the available space in [buildDir](Option-‣-buildDir)
drops below 1GB.

**Default:**

`4_294_967_296` (4GB)
