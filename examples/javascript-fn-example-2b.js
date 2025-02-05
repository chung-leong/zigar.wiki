import { runCallback, setCallback } from './javascript-fn-example-2.zig';

setCallback((number, text) => console.log(`number = ${number}, text = ${text.string}`));
runCallback();
setCallback(null);
