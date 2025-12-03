import { __zigar, symlink } from './event-symlink-example-1.zig';
const { on } = __zigar;

on('symlink', (evt) => {
  console.log(evt);
  return true;
})

symlink('/var/mushroom/kingdom/luigi.txt', '/var/mushroom/kingdom/mario.txt');
