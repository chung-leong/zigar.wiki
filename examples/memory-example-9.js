import { call } from './memory-example-9.zig';

call((arg1, arg2) => {
    console.log(typeof arg1);
    console.log(typeof arg2);
});
