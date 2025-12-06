const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const shutdown = work_queue.promisify(.shutdown);
pub const print = work_queue.promisify(worker.print);

const worker = struct {
    pub fn print() !void {
        var file = try std.fs.openFileAbsolute("/index.html", .{});
        defer file.close();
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
};
