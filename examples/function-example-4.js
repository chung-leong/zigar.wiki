import { sha } from './function-example-4.zig';

const text = "My hovercraft is full of eels";

console.log(sha(text).string);
console.log(sha(text, { version: 2 }).string);
console.log(sha(text, { version: 1 }).string);
console.log(sha(text, { version: 3, uppercase: true }).string);
