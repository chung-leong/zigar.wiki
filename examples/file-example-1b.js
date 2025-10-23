import { print } from './file-example-1.zig';

const s = Object('Hello world\n');
print(s);
s.close();
