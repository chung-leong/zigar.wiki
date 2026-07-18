JavaScript | [PHP](Interface-struct-‣-Allocator-(JavaScript-interface)-ᴾᴴᴾ)

---
[std.mem.Allocator](https://ziglang.org/documentation/0.15.2/std/#std.mem.Allocator)'s functions 
are not available in PHP. You have to use the following instead:

* [alloc(len, align)](Allocator.alloc(len\[,-align-=-1\])-ᴾᴴᴾ)
* [free(arg)](Allocator.free(arg)-ᴾᴴᴾ)
* [dupe(arg)](Allocator.dupe(arg)-ᴾᴴᴾ)
