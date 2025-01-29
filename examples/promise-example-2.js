import { getText } from './promise-example-2.zig';

const text = await getText();
console.log(text.string);
