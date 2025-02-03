import { Callback, runCallback, setCallback } from './javascript-fn-example-1.zig';

function hello(number, text) {
  console.log(`number = ${number}, text = ${text.string}`);
}
const callback = new Callback(hello);
console.log(callback);

setCallback(callback);
runCallback();
setCallback(null);
runCallback();
