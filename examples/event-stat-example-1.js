import { __zigar, stat } from './event-stat-example-1.zig';
const { on } = __zigar;

on('stat', (evt) => {
  console.log(evt);
  return { size: 1234, ctime: 12340000000, mtime: 45670000000 };
})

const info = stat('/var/mushroom/kingdom/mario.txt');
console.log(info.valueOf());
