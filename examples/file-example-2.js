import { __zigar, print } from './file-example-2.zig';

print('hello');
// redirecting stderr to null
const stderr = __zigar.redirect('stderr', null);
print('world');
// restoring stderr
__zigar.redirect('stderr', stderr);
print('hello');
