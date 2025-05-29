import { allocator, isAligned } from './allocator-js-example-1.zig';

const dv1 = allocator.alloc(128, 256);
const dv2 = allocator.alloc(128, 256);
console.log(`aligned = ${isAligned(dv1, 256)}`);
console.log(`aligned = ${isAligned(dv2, 256)}`);
allocator.free(dv1);
allocator.free(dv2);