import { returnString, freeString } from './memory-example-7.zig';

const s = returnString();
console.log(s.string);
console.log(s.dataView);
freeString(s);
