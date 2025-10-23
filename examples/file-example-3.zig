const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.DebugAllocator(.{}).init;
var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub fn startup() !void {
    try work_queue.init(.{
        .allocator = gpa.allocator(),
        .n_jobs = 1,
    });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    return work_queue.deinitAsync(promise);
}

pub const print = work_queue.promisify(worker.print);

const worker = struct {
    pub fn print() !void {
        var file = try std.fs.openFileAbsolute("/index.html", .{});
        defer file.close();
        const stdout = std.io.getStdOut();
        var buffer: [1024]u8 = undefined;
        while (true) {
            const len = try file.read(&buffer);
            if (len == 0) break;
            _ = try stdout.write(buffer[0..len]);
        }
    }
};
