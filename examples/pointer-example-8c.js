import { ptr } from './pointer-example-8.zig';

try {
    ptr.length = 11;
} catch (err) {
    console.log(err.message);
}
