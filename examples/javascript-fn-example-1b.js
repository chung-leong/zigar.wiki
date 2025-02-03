import { runCallback, setCallback } from './javascript-fn-example-1.zig';

setCallback((number, text) => console.log(`number = ${number}, text = ${text.string}`));
runCallback();
