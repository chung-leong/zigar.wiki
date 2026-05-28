import { AllocationError, FileOpenError } from './error-set-example-1.zig';

console.log(FileOpenError.OutOfMemory === AllocationError.OutOfMemory);
console.log(FileOpenError.OutOfMemory instanceof FileOpenError);
console.log(AllocationError.OutOfMemory instanceof AllocationError);
