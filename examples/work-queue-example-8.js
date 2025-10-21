import { sequence, shutdown, startup } from './work-queue-example-8.zig';

startup();
try {
    for await (const number of sequence(7)) {
        // stderr is unbuffered so text appear immediately
        process.stderr.write(`${number}\n`);
    }
} finally {
    await shutdown();
}
