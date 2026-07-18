JavaScript | [PHP](Meta-types-ᴾᴴᴾ)

---
Certain Zig types can be represented in JavaScript in multiple ways. The best example is 
`[]const u8`. Very often the type is used to store a text string. At times it's used to store 
opaque binary data, in which case a 
[Uint8Array](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Uint8Array) 
would make better sense. If the `u8`s are pixel values, then perhaps a 
[Uint8ClampedArray](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Uint8ClampedArray)
is better, since that's what the browser's 
[ImageData](https://developer.mozilla.org/en-US/docs/Web/API/ImageData/ImageData) expects. Finally,
the `[]const u8` could simply be a series of positive numbers that happen to never exceed 255.

By default, Zigar gives you a [Zig data object](Zig-data-structures-in-javascript). Through its 
[speical properties](Special-properties) and [methods](Special-methods), you can obtain the right
form for a given situation:

```js
slice.string => "Hello"
slice.typeArray => Uint8Array(5) [ 104, 101, 108, 108, 111 ]
slice.clampedArray => Uint8ClampedArray(5) [ 104, 101, 108, 108, 111 ]
slice.valueOf() => [ 104, 101, 108, 108, 111 ]
```

To make the transition from Zig to JS more seamless, you can tell Zigar to automatically perform
the above operation for you using its **meta-type** mechanism. It's based on functions declared in a 
namespace under a special name:

```zig
const std = @import("std");

pub const string: []const u8 = "Hello";
pub const typed_array = string;
pub const clamped_array = string;
pub const plain = string;

const module = @This();
pub const @"meta(zigar)" = struct {
    pub fn isDeclString(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .string;
    }

    pub fn isDeclClampedArray(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .clamped_array;
    }

    pub fn isDeclTypedArray(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .typed_array;
    }

    pub fn isDeclPlain(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .plain;
    }
};
```
```js
import { clampedArray, plain, string, typedArray } from './meta-type-example-1.zig';

console.log({ string, clampedArray, typedArray, plain });
```
```
{
  string: 'Hello',
  clamped_array: Uint8ClampedArray(5) [ 72, 101, 108, 108, 111 ],
  typed_array: Uint8Array(5) [ 72, 101, 108, 108, 111 ],
  plain: [ 72, 101, 108, 108, 111 ]
}
```

If you're unfamiliar with Zig's `@"some name"` syntax, all it does is let you use non-alphanumeric
characters in an identifier.

`@"meta(zigar)` must be in the root namespace. Its functions can impact on all namespaces in-use, 
including those in `std`.

During the export process, these functions are called in the same order as they're listed in the 
example above and below. The first to return `true` determines the meta type:

```zig
const std = @import("std");

pub const string: []const u8 = "Hello";
pub const typed_array: []const f32 = &.{ 1, 2, 3, 4 };

pub const @"meta(zigar)" = struct {
    pub fn isDeclString(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
        return false;
    }

    pub fn isDeclClampedArray(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
        return true;
    }

    pub fn isDeclTypedArray(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
        return true;
    }

    pub fn isDeclPlain(comptime T: type, comptime _: std.meta.DeclEnum(T)) bool {
        return true;
    }
};
```
```js
import { string, typed_array } from './meta-type-example-2.zig';

console.log({ string, typed_array });
```
```
{
  string: Uint8ClampedArray(5) [ 72, 101, 108, 108, 111 ],
  typed_array: Float32Array(4) [ 1, 2, 3, 4 ]
}
```

In the example above, because `isDeclString()` returns false, `string` becomes a 
`Uint8ClampedArray` as that's another possible way to representing a slice of `u8` and 
`isDeclClampedArray()` return true. The first function that is called for an `f32` slice is 
`isDeclTypedArray()` on the other hand so `typed_array` becomes a `Float32Array`.

The `isFieldXXX` and `isArgumentXXX` sets of functions operate in an analogous manner for assigning
meta-type to fields and callback arguments.

---
[Text String](Meta-type-‣-Text-string) | 
[Clamped array](Meta-type-‣-Clamped-array) |
[Typed array](Meta-type-‣-Typed-array) | 
[Plain object](Meta-type-‣-Plain-object)
