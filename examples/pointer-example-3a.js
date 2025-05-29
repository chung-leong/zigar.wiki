import module from './pointer-example-3.zig';

module.ptr['*'] = { number1: 123, number2: 456 };
module.a.print();