import { FileOpenError } from './error-set-example-1.zig';

console.log(FileOpenError(151));
console.log(FileOpenError('Error: Access denied'));
console.log(FileOpenError('AccessDenied'));
console.log(FileOpenError(42));

