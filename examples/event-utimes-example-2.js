import { __zigar, setTimes } from './event-utimes-example-2.zig';
const { on } = __zigar;

on('open', (evt) => {
  return new Uint8Array(16);
});
on('utimes', (evt) => {
  console.log(evt);
  return true;
});

setTimes('/var/mushroom/kingdom/mario.txt', [
  { sec: 5000, usec: 1234 },
  { sec: 8000, usec: 4567 },
]);
