const std = @import("std");

pub fn hello() void {
    return std.debug.print("Hello world\n", .{});
}
