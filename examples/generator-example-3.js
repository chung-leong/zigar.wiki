import { getStrings, start, stop } from './generator-example-3.zig';

try {
    start();
    for await (const s of getStrings());
} catch (err) {
    console.error(err);
} finally {
    stop();
}
