const std = @import("std");

pub fn print(path: []const u8) !void {
    var file = try std.fs.openFileAbsolute(path, .{});
    defer file.close();
    const stdout = std.io.getStdOut();
    var buffer: [128]u8 = undefined;
    while (true) {
        const read = try file.read(&buffer);
        if (read == 0) break;
        _ = try stdout.write(buffer[0..read]);
    }
}
