[JavaScript](Compatibility) | PHP

---
Php-zigar is designed to work with PHP 8.1 to 8.5.

It's been tested on Linux (x86-64), MacOS (x86-64 and ARM-64), and Windows (x86-64).

Support for 32-bit is possible. There's currently no plan though to actually implement it.

You'll get an error if you try to build the extension for Windows on ARM-64. Any attempt to build 
it for Linux with [MUSL](https://en.wikipedia.org/wiki/Musl) will likewise fail.
