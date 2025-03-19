import { allocator, Point } from './allocator-js-example-2.zig';

const dv1 = allocator.dupe('Hello world');
allocator.free(dv1);
const dv2 = allocator.dupe(new DataView(new ArrayBuffer(128)));
allocator.free(dv2);
const dv3 = allocator.dupe(new Int32Array([ 1, 2, 3, 4 ]));
allocator.free(dv3);
const point = allocator.dupe(new Point({ x: 1, y: 2 }));
allocator.free(point);
