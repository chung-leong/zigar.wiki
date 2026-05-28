import { AllocationError, FileOpenError } from './error-set-example-1.zig';

console.log(Number(FileOpenError.AccessDenied));
console.log(Number(FileOpenError.OutOfMemory));
console.log(Number(FileOpenError.FileNotFound));
console.log(Number(AllocationError.OutOfMemory));
