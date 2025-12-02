import { __zigar, utimes } from './event-utimes-example-1.zig';
const { on } = __zigar;

on('utimes', (evt) => {
  console.log(evt);
  return true;
});

utimes('/var/mushroom/kingdom/mario.txt', [
  { sec: 5000, usec: 1234 },
  { sec: 8000, usec: 4567 },
]);
