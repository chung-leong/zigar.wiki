import { __zigar, rename } from './event-rename-example-1.zig';
const { on } = __zigar;

on('rename', (evt) => {
  console.log(evt);
  return true;
})

rename('/var/mushroom/kingdom/mario.txt', '/var/mushroom/kingdom/luigi.txt');
