import { call } from './memory-example-11.zig';

call((ptr) => {
    const point = ptr['*'];
    console.log(point.valueOf());
    console.log(point.dataView);
});
