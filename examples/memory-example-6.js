import { print, returnString } from './memory-example-6.zig';

print();
const { typedArray } = returnString();
typedArray[0] = 123;
print();
