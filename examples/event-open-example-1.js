import { __zigar, close, open, write } from './event-open-example-1.zig';
const { on } = __zigar;

const array = [];

on('open', (evt) => {
  console.log(evt);
  return array;
})

const fd = open('/var/mushroom/kingdom/mario.txt', { ACCMODE: 'WRONLY' }, 0o666);
write(fd, 'This is a test');
close(fd);

console.log(array);
console.log(new TextDecoder().decode(array[0]));