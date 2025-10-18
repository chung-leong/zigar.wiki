import { fileURLToPath } from 'node:url';
import { WASI } from 'node:wasi';
import { __zigar, print } from './system-object-wasi-example-1.zig';
const { set } = __zigar;

set('wasi', new WASI({
  version: 'preview1',
  args: [],
  env: {},
  preopens: { '/': '/' },
}));

const path = fileURLToPath(import.meta.url);
print(path);
