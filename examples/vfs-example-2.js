import { __zigar, create } from './vfs-example-2/module.zig';

const array = [];
__zigar.on('open', ({ path }) => {
  if (path === 'vfs/file1') return array;
});
create('/vfs/file1', 'Ralph Wiggum');
console.log(array);
const blob = new Blob(array);
console.log(await blob.text());
