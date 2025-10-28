import { __zigar, die } from './panic-example-1.zig';

__zigar.on('open', (evt) => {
  console.log(evt);
});

die();