import { hello, shutdown, startup } from './work-queue-example-7.zig';

await startup(1);
try {
    await hello();
} finally {
    await shutdown();
}
