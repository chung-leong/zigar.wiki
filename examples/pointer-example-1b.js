import module from './pointer-example-1.zig';

module.b.child.number1 = -123;
module.b.ptr.number1 = 123;
module.b.child.print();
module.b.ptr.print();
module.a.print();
