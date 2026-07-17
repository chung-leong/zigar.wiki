const std = @import("std");

var copy: std.fs.File = undefined;

pub fn print(file: std.fs.File) !void {
    // save a copy for printAgain()
    copy = file;
    var write_buffer: [1024]u8 = undefined;
    var stdout_writer = std.fs.File.stdout().writer(&write_buffer);
    const stdout = &stdout_writer.interface;
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = try file.read(&read_buffer);
        if (len == 0) break;
        _ = try stdout.write(read_buffer[0..len]);
    }
    try stdout.flush();
}

pub fn printAgain() !void {
    try print(copy);
}
