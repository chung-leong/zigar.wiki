import { spawn, startup, shutdown } from './thread-example-1.zig';

startup();
spawn(() => {
    console.log('Hello world');
});
await new Promise(r => setTimeout(r, 200));
shutdown();