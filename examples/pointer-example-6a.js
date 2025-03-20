import { setU8 } from './pointer-example-6.zig';

const buffer = new ArrayBuffer(5);
setU8(buffer, 8);
console.log(buffer);
