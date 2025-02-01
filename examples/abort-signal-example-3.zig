const zigar = @import("zigar");

pub fn call(cb: *const fn (zigar.function.AbortSignal) void) void {
    var value: i32 = 1;
    cb(.{ .ptr = &value });
}
