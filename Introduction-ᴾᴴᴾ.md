[JavaScript](Introduction) | PHP

---
## What is Zig?

[Zig](https://ziglang.org/) is a general-purpose programming language and toolchain for maintaining
robust, optimal and reusable software. Its powerful metaprogramming model allows it to interoperate
easily with other languages, including dynamic ones like JavaScript.

```zig
const std = @import("std");

pub fn main() void {
    std.debug.print("Hello world!", .{});
} 
```

## What is Zigar?

Zigar is a toolkit for running Zig code in a JavaScript or PHP environment. It lets you use Zig in 
web apps, server-side apps, and desktop apps. It consists of a runtime for accessing Zig data
structures, adapters that perform call marshalling, and a module managing the compilation process.

```php
<?php

$src_path = __DIR__ . "/zig/scratch.zig";
$lib_path = __DIR__ . "/lib/hello.zigar";
zigar_compile_module($src_path, $lib_path);
$m = zigar_load_module($lib_path);
$m->main();
```
```
Hello world!
```

## What can I do with Zigar?

Zigar allows you to:

* Create cross-platform desktop applications with full access to system resources and the user
  interface powered by popular web tech like React and Svelte
* Create server-side applications with full access to system resources
* Create high-performance, multithreaded 
  [WebAssembly](https://developer.mozilla.org/en-US/docs/WebAssembly) code for data-intensive 
  operations in the web browser

---
[A simple tutorial](A-simple-tutorial-ᴾᴴᴾ)
