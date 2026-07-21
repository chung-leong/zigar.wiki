extern fn main(c_int, [*c][*c]u8) c_int;

pub fn save(path: [:0]const u8, name: [:0]const u8) !void {
    var args = [_][*c]const u8{ "", path, name };
    if (main(args.len + 1, @ptrCast(&args)) != 0) return error.Unexpected;
}
