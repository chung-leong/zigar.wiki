var numbers = [_]u32{ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9 };
pub var ptr: [*:5]u32 = @ptrCast(&numbers);

// export a function so Zigar would produce a executable file when the example is compiled
// for WebAssembly
pub fn dummy() void {}
