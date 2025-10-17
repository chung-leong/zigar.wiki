import { __zigar, print } from './special-exports-example-1.zig';
const { set } = __zigar;

set('env', {
    HOME: '/home/fake',
    USER: 'fake',
});
print();
