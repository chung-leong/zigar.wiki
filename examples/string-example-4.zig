pub const Callback = fn ([]const u8) error{Unexpected}!void;

pub fn call(cb: *const Callback) !void {
    try cb("Hello world!");
}

pub const @"meta(zigar)" = struct {
    pub fn isArgumentString(comptime FT: type, comptime arg_index: usize) bool {
        _ = arg_index;
        return switch (FT) {
            Callback => true,
            else => false,
        };
    }
};
