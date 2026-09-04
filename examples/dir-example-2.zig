const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

pub fn print(dir: std.Io.Dir, name: []const u8) !void {
    var file = try dir.openFile(io, name, .{});
    defer file.close(io);
    var stdout = std.Io.File.stdout();
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
        if (len == 0) break;
        _ = try stdout.writeStreaming(io, "", &[1][]const u8{read_buffer[0..len]}, 1);
    }
    _ = try stdout.writeStreaming(io, "", &[1][]const u8{"\n"}, 1);
}
