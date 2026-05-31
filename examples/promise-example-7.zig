const std = @import("std");

const zigar = @import("zigar");

fn test1() anyerror!i32 {
    return 1234;
}

fn test2(promise: zigar.function.Promise(bool)) void {
    promise.resolve(true);
}

comptime {
    std.debug.assert(zigar.function.PromiseOf(test1) == zigar.function.Promise(anyerror!i32));
    std.debug.assert(zigar.function.PromiseOf(test2) == zigar.function.Promise(bool));
}
