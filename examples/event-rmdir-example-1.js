import { __zigar, rmdir } from './event-rmdir-example-1.zig';
const { on } = __zigar;

on('rmdir', (evt) => {
  console.log(evt);
  return true;
})

rmdir('/var/mushroom/kingdom');
