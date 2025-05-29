const std = @import("std");
pub const allocUpperString = std.ascii.allocUpperString;

pub const @"meta(zigar)" = struct {
    pub fn isRetvalString(comptime func: anytype) bool {
        const list = .{
            std.ascii.allocUpperString,
        };
        return inline for (list) |f| {
            if (@TypeOf(func) == @TypeOf(f) and func == f) break true;
        } else false;
    }
};
