import { hello, world, startup, shutdown } from './work-queue-example-1.zig';

startup(4);
await hello('Tony');
await world();
await shutdown();
