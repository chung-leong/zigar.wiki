import { getStrings, start, stop } from './generator-example-1.zig';

try {
    start();
    for await (const s of getStrings()) {
        console.log(s.string);
        await new Promise(r => setTimeout(r, 100));
    }
} finally {
    stop();
}
