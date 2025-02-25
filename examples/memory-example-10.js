import { call } from './memory-example-10.zig';

call((point) => {
    console.log(point.valueOf());
    console.log(point.dataView);
});
