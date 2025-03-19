import { allocator } from './allocator-js-example-1.zig';

const dv = allocator.alloc(4);
allocator.free(dv);
