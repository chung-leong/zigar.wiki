import { runCallback, setCallback, start, shutdown } from './javascript-fn-example-4.zig';

start();
setTimeout(() => shutdown(), 50);
setCallback(async () => 1234);
runCallback();
