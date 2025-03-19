import { allocator, Point } from './allocator-js-example-2.zig';

const dv = allocator.alloc(4);
allocator.free(dv);
const point = new Point({ x: 1, y: 2 }, { allocator });
allocator.free(point);
