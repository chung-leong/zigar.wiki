const std = @import("std");

pub fn save(writer: std.io.AnyWriter) !void {
    var buffer: [16]u8 = undefined;
    for (&buffer, 0..) |*ptr, i| ptr.* = @intCast(i);
    _ = try writer.write(&buffer);
    _ = try writer.write(buffer[0..4]);
}
