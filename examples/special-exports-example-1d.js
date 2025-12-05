import { __zigar, hello } from './special-exports-example-1.zig';
const { on } = __zigar;

on('log', ({ message }) => {
    console.log(`Zig output: "${message}"`);
    return true;
});
hello();
