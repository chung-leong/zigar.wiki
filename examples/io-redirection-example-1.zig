const std = @import("std");

const zigar = @import("zigar");

pub fn call(path: []const u8, fn_name: [:0]const u8) !void {
    var lib = try std.DynLib.open(path);
    defer lib.close();
    const fn_ptr = lib.lookup(*const fn () void, fn_name) orelse return error.UnableToFindFunction;
    try zigar.io.redirect(fn_ptr);
    fn_ptr();
}
