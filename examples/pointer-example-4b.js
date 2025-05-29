import { set, I32 } from './pointer-example-4.zig'

var a = 1234;
set(new I32(a), 5678);
console.log(a);
