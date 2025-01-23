import { Pixels } from './clamped-array-example-1.zig';

const pixels = new Pixels([ [ 255, 255, 255, 255 ], [ 0, 0, 0, 0 ] ]);
console.log(pixels.typedArray);
console.log(pixels.clampedArray);
pixels.clampedArray[0] = 300;
pixels.clampedArray[1] = -5;
console.log(pixels.valueOf());
