import { call } from './memory-example-12.zig';

call(async (ptr) => {
    const point = ptr['*'];
    console.log(point.valueOf());
    await Promise.resolve();
    console.log(point.valueOf());
});
