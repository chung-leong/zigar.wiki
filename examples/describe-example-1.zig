const std = @import("std");

pub fn save(path: []const u8, text: []const u8) !void {
    var file = try std.fs.openFileAbsolute(path, .{});
    defer file.close();
    _ = try file.write(text);
}
