import { call } from './promise-example-6.zig';

call(async () => { throw new Error('Out of memory') });
call(async () => { throw new Error('Dingo ate my baby') });
