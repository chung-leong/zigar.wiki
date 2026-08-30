const std = @import("std");

pub fn print(dir: std.Io.Dir, name: []const u8) !void {
    var file = try dir.openFile(name, .{});
    defer file.close();
    var write_buffer: [1024]u8 = undefined;
    var stdout_writer = std.Io.File.stdout().writer(&write_buffer);
    const stdout = &stdout_writer.interface;
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = try file.read(&read_buffer);
        if (len == 0) break;
        _ = try stdout.write(read_buffer[0..len]);
    }
    _ = try stdout.write("\n");
    try stdout.flush();
}
