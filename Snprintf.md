This example will show you how you can use `snprintf()`, a function from the C standard library,
in Javascript. "Why on earth would I want to do that?" might be your immediate question. The
answer is "because it's there". This example is meant to demonstrate the power of Zig, how it
allows you to do things that you can't do in C. It's meant to show how, thanks to the Zig compiler,
you can employ C code in situations where you'd never imagine.

Thie example comes in two parts. In the first part, we'd be using `snprintf()` (and friends) in
Node.js. The actual function in glibc or msvcrt would actually be invoked from JavaScript.
In the second part, we'd create a React app that uses libc in WebAssembly.

## Node.js test scripts

We'll first initialize the test project and create a couple sub-directories:

```sh
mkdir snprintf
cd snprintf
npm init -y
npm install node-zigar
mkdir src zig
```

In `zig`, we add the file `functions.zig`:

```zig
const c = @cImport(
    @cInclude("stdio.h"),
);

pub const snprintf = c.snprintf;
pub const sprintf = c.sprintf;
pub const printf = c.printf;
pub const fprintf = c.fprintf;
pub const fopen = c.fopen;
pub const fclose = c.fclose;

pub const I8 = i8;
pub const I16 = i16;
pub const I32 = i32;
pub const I64 = i64;
pub const Usize = usize;
pub const F64 = f64;
pub const CStr = [*:0]const u8;
```

Basically, we're exporting a number of function from
[stdio.h](https://cplusplus.com/reference/cstdio/) along with some standard types.

### Using snprintf

In `src`, we add the file `snprintf.js`:

```js
require('node-zigar/cjs');
const { snprintf, I32, F64, CStr } = require('../zig/functions.zig');

const format = 'hello world %d %.9f %s\n';
const args = [ new I32(1234), new F64(Math.PI), new CStr('donut') ];
const len = snprintf(null, 0, format, ...args);
const buffer = new Buffer.alloc(len);
snprintf(buffer, buffer.length, format, ...args);
console.log(buffer.toString());
```

The example code calls
[`snprintf()`](https://cplusplus.com/reference/cstdio/snprintf/)
twice: the first time to calculate the number of bytes require and a second time
to write into the buffer.

In the array `args` we have our variable arguments. These must be Zig data objects, since type
info for them is not available from the function the declaration. They must match the specifiers
in the format string. `%d` means 32-bit signed integer. `%f` means 64-bit floating point number.
`%s` means zero-terminated string.

In the terminal, we run the script with the following command:

```
node src/snprintf.js
```
```
hello world 1234 3.141592654 donut
```

### Using sprintf

[`sprintf()`](https://cplusplus.com/reference/cstdio/sprintf/) is an older, unsafe version of
`snprintf()`. Just for fun we'll test what happens when we pass a buffer insufficiently large for
the output string:

```js
require('node-zigar/cjs');
const { sprintf, I32, F64, CStr } = require('../zig/functions.zig');

const format = 'hello world %d %.9f %s\n';
const args = [ new I32(1234), new F64(Math.PI), new CStr('donut') ];
const buffer = new Buffer.alloc(16);
sprintf(buffer, format, ...args);
console.log(buffer.toString());
```
```
hello world 1234
free(): invalid next size (fast)
Aborted (core dumped)
```

As expected, we get a buffer overflow error.

### Using printf

[`printf()`](https://cplusplus.com/reference/cstdio/printf/) outputs a formatted string to
`stdout`:

```js
require('node-zigar/cjs');
const { printf, I8, I16, Usize } = require('../zig/functions.zig');

const format = 'hello world %hhd %hd %zx\n';
const args = [ new I8(123), new I16(1234), new Usize(0xFFFF_FFFFn) ];
printf(format, ...args);
```
```
hello world 123 1234 ffffffff
```

`%hhd` means 8-bit signed integer. `%hd` means 16-bit signed integer. `%zx` means `size_t`
in hexadecimal.

`printf()` actually doesn't get invoked here, because Zigar intercepts calls to the function in
order to redirect the output to `console.log()`.
[`vsnprintf()`](https://cplusplus.com/reference/cstdio/vsnprintf/) is the function that gets
called.

### Using fprintf

[`fprintf()`](https://cplusplus.com/reference/cstdio/fprintf/) outputs a formatted string to a
file:

```js
require('node-zigar/cjs');
const { fopen, fclose, fprintf, I8, I16, Usize } = require('../zig/functions.zig');
const { readFileSync } = require('fs');

const format = 'hello world %hhd %hd %zx\n';
const args = [ new I8(123), new I16(1234), new Usize(0xFFFF_FFFFn) ];
const f = fopen('hello.txt', 'w');
fprintf(f, format, ...args);
fclose(f);
console.log(readFileSync('hello.txt', 'utf8'));
```
```
hello world 123 1234 ffffffff

```

Like `printf()`, calls to `fprintf()` are intercepted by Zigar. After checking that the file handle
isn't `stdout` or `stderr`, it would call
[`vfprintf()`](https://cplusplus.com/reference/cstdio/vfprintf/) to write to the file.

### Obtaining stdin, stdout, and stderr

On certain platforms, `stdin`, `stdout`, and `stderr` aren't actual variables. They're macros that
expands to function calls. You can't export them in the normal way. Use the following function to
obtain the standard streams instead:

```zig
pub fn stream(num: i32) ?*c.FILE {
    if (comptime @hasDecl(c, "__acrt_iob_func")) {
        // msvcrt
        return c.__acrt_iob_func(@intCast(num));
    } else {
        const names = .{ "stdin", "stdout", "stderr" };
        return inline for (names, 0..) |name, index| {
            if (num == index) {
                // on the Mac we get a function returning the stream instead of the stream
                const s = @field(c, name);
                return if (@typeInfo(@TypeOf(s)) == .Fn) s() else s;
            }
        } else null;
    }
}
```