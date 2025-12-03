import { hello, shutdown, startup, world } from './work-queue-example-1.zig';

await startup(4);
await hello('Tony');
await world();
await shutdown();
