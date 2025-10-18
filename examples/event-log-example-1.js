import { __zigar, hello } from './event-log-example-1.zig';
const { on } = __zigar;

on('log', (evt) => {
  console.log(evt);
  return true;
});
hello();
