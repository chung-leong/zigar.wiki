import { __zigar, getStat } from './event-stat-example-2.zig';
const { on } = __zigar;

on('open', (evt) => {
  return new Uint8Array(16);
});
on('stat', (evt) => {
  console.log(evt);
  return { size: 1234, ctime: 12340000000, mtime: 45670000000 };
});

const info = getStat('/var/mushroom/kingdom/mario.txt');
console.log(info.valueOf());
