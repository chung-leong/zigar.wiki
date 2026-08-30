const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

const zigar = @import("zigar");

const WorkQueue = zigar.thread.WorkQueue(worker);
var work_queue: WorkQueue = .{};

pub fn startup(num_threads: usize, promise: zigar.function.PromiseArgOf(WorkQueue.waitAsync)) !void {
    try work_queue.init(.{
        .n_jobs = num_threads,
        .thread_start_params = .{"/tmp/no-where"},
    });
    work_queue.waitAsync(promise);
}

const worker = struct {
    threadlocal var file: ?std.Io.File = null;

    pub fn onThreadStart(path: []const u8) !void {
        file = try std.Io.Dir.openFileAbsolute(io, path, .{});
    }
};
