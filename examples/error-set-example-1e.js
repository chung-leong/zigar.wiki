import { AllocationError, FileOpenError } from './error-set-example-1.zig';

console.log(String(FileOpenError.AccessDenied));
console.log(String(FileOpenError.OutOfMemory));
console.log(String(FileOpenError.FileNotFound));
console.log(String(AllocationError.OutOfMemory));
