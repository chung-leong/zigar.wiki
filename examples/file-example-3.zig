const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const shutdown = work_queue.promisify(.shutdown);
pub const print = work_queue.promisify(worker.print);

const worker = struct {
    pub fn print() !void {
        var file = try std.Io.Dir.openFileAbsolute(io, "/index.html", .{});
        defer file.close(io);
        var write_buffer: [1024]u8 = undefined;
        var stdout_writer = std.Io.File.stdout().writer(io, &write_buffer);
        const stdout = &stdout_writer.interface;
        var read_buffer: [1024]u8 = undefined;
        while (true) {
            const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
            if (len == 0) break;
            _ = try stdout.write(read_buffer[0..len]);
        }
        try stdout.flush();
    }
};
