import { __zigar, readlink } from './event-readlink-example-1.zig';
const { on } = __zigar;

on('readlink', (evt) => {
  console.log(evt);
  return '/var/mushroom/kingdom/luigi.txt';
})

const result = readlink('/var/mushroom/kingdom/mario.txt');
console.log(result.string);
