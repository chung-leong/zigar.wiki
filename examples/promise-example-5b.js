import { call } from './promise-example-5.zig';

call(({ callback }) => callback('Hello'));
call(({ callback }) => callback(null, 'World'));