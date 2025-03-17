import { setU8 } from './pointer-example-4.zig';

const array = new Uint8Array(5);
setU8(array, 42);
console.log(array);
