import { __zigar, print } from './system-object-env-example-1.zig';
const { set } = __zigar;

set('env', {
    HOME: '/home/fake',
    USER: 'fake',
});
print();
