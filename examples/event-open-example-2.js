import { __zigar, stat } from './event-open-example-2.zig';
const { on } = __zigar;

on('open', (evt) => {
  console.log(evt);
  return new Uint8Array(16);
});

const info = stat('/var/mushroom/kingdom/mario.txt');
console.log(info.valueOf());
