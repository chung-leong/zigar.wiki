const std = @import("std");

pub fn print(text: []const u8) void {
    std.debug.print("{s}\n", .{text});
}
