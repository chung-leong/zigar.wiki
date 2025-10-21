import { platform } from 'node:os';
import { fileURLToPath } from 'node:url';
import { __zigar, call } from './io-redirection-example-1.zig';
const { on } = __zigar;

let ext;
switch (platform()) {
  case 'win32': ext = 'dll'; break;
  case 'darwin': ext = 'dynlib'; break;
  default: ext = 'so'; break;
}
on('log', (evt) => {
  console.log(evt);
  return true;
});
const path = fileURLToPath(new URL(`./lib/print.${ext}`, import.meta.url));
call(path, 'print');
