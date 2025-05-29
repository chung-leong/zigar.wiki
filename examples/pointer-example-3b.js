import module from './pointer-example-3.zig';

console.log(module.int_ptr['*']);
module.int_ptr['*'] = 555;
console.log(module.int_ptr['*']);
