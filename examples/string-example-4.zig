pub const Callback = fn ([]const u8) error{Unexpected}!void;

pub fn call(cb: *const Callback) !void {
    try cb("Hello world!");
}

pub const @"meta(zigar)" = struct {
    pub fn isArgumentString(comptime _: type, comptime _: usize) bool {
        return true;
    }
};
