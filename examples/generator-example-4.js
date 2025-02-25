import { splitSequence, start, stop } from './generator-example-4.zig';

try {
    start();
    for await (const s of splitSequence('hello||world||123||chicken', '||')) {
        console.log(s.string);
    }
} finally {
    stop();
}
