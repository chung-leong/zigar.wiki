import { pointless, start, stop } from './abort-signal-example-2.zig';

try {
    await start();
    const signal = AbortSignal.timeout(200);
    const numbers = await pointless({ signal });
    console.log(numbers.valueOf());
} finally {
    await stop();
}
