import { print, startup, shutdown } from './work-queue-example-2.zig';

startup(4);
await print();
await shutdown();
