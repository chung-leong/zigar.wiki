import { __zigar, unlink } from './event-unlink-example-1.zig';
const { on } = __zigar;

on('unlink', (evt) => {
  console.log(evt);
  return true;
})

unlink('/var/mushroom/kingdom/mario.txt');
