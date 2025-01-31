import { call } from './generator-example-6.zig';

call(async function*() {
    for (let i = 0; i < 5; i++) {
        yield `string ${i}`;
    }
});
