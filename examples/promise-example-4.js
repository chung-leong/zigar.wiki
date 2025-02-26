import { calcFactorial, start, stop } from './promise-example-4.zig';
import { availableParallelism } from 'os';

try {
    start(availableParallelism());
    const f = await calcFactorial(500);
    console.log(f);
} finally {
    await stop();
}
