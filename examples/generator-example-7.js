import { call } from './generator-example-7.zig';

call(async function*() {
    try  {
        for (let i = 0; i < 10; i++) {
            console.log(`generating: ${i}`);
            yield i;
        }
    } finally {
        console.log(`finally`);
    }
    console.log(`the end`);
});
