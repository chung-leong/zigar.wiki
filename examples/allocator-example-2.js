import { default as mod, dupe, print } from './allocator-example-2.zig';

try {
    mod.text_ptr = dupe('Hello world');
} catch (err) {
    // assignment to pointer will fail because pointers in Zig memory 
    // cannot point to JavaScript memory 
}
print();
mod.text_ptr = dupe('Hello world', { allocator: mod.zigAllocator });
print();
