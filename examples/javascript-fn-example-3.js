import { runCallback, setCallback } from './javascript-fn-example-3.zig';

setCallback(async () => 1234);
runCallback();
