import { print, startup, shutdown } from './work-queue-example-3.zig';

startup(4);
await print();
await shutdown();
