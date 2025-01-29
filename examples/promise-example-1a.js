import { getText } from './promise-example-1.zig';

const text = await getText();
console.log(text.string);
