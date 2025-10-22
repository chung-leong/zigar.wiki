import { __zigar, mkdir } from './event-mkdir-example-1.zig';
const { on } = __zigar;

on('mkdir', (evt) => {
  console.log(evt);
  return new Map();
})

mkdir('/var/mushroom/kingdom', 0o666);
