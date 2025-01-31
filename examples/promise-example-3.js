import { getText, start, stop } from './promise-example-3.zig';

try {
    start();
    const text = await getText();
    console.log(text.string);
} finally {
    stop();
}
