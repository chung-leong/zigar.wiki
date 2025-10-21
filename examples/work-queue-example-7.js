import { hello, shutdown, startup } from './work-queue-example-7.zig';

startup();
try {
    await hello();
} finally {
    await shutdown();
}
