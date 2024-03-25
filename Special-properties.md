Each Zig object has a set of special properties: 

* [dataView](#dataView)
* [base64](#base64)
* [typedArray](#typedArray)
* [string](#string)
* [S](#%24)

## dataView

The [DataView](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/DataView)
of the object's underlying bytes. Should be considered volatile as its buffer can become detached 
during WebAssembly memory reallocation. Do not create a long-living reference to it.

## base64

A base64 string containing the object's underlying bytes. Can be used to embed the content of a struct 
into a URL. Example:

```zig
pub const Hello = struct {
    number1: i32 = 0,
    number2: i32 = 0,
    number3: i32 = 0,
};
```
```js
import { Hello } from './base64-example-1.zig';

const hello = new Hello({ number1: 1000, number2: 2000 });
const url = new URL(`http://example.net/?s=${hello.base64}`);
const helloCopy = new Hello({ base64: url.searchParams.get('s') });
console.log(hello.valueOf());
console.log(helloCopy.valueOf());
```
```
{ number1: 1000, number2: 2000, number3: 0 }
{ number1: 1000, number2: 2000, number3: 0 }
```

## typedArray

[TypedArray](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/TypedArray) 
view the object's underlying bytes. Should be consider volatile as well. Available only for arrays 
(including multi-dimensional ones) and slices of integers, floats, and vectors.

## string

The content of the object interpreted as a Unicode string. Available only for arrays and slices of 
`u8` and `u16`.

## $

The dollar-sign property represents the value of the object. Its main purpose is to allow you to
assign a new value to the object as a whole. For example, suppose you have an instance of the 
following struct:

```zig
pub const Hello = struct {
    number1: i32 = 0,
    number2: i32 = 0,
    number3: i32 = 0,
};
```

Assignment to its `$` would basically reinitialize the object:

```js
import { Hello } from './dollar-sign-example-1.zig';

const hello = new Hello({ number1: 1000, number2: 2000 });
console.log(hello.valueOf());
hello.$ = { number3: 3000 };
console.log(hello.valueOf());
```
```
{ number1: 1000, number2: 2000, number3: 0 }
{ number1: 0, number2: 0, number3: 3000 }
```

The dollar sign is also the mean by which you can access the value of a standalone scalar:

```zig
pub const I32 = i32;
```
```js
import { I32 } from './dollar-sign-example-2.zig';

const number = new I32(1234);
console.log(number);
console.log(number.$);
```
```
i32 {
  [Symbol(memory)]: DataView {
    byteLength: 4,
    byteOffset: 0,
    buffer: ArrayBuffer { [Uint8Contents]: <d2 04 00 00>, byteLength: 4 }
  }
}
1234
```
