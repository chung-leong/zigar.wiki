const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub fn shutdown(promise: zigar.function.Promise(void)) !void {
    work_queue.deinitAsync(promise);
}

pub const print = work_queue.promisify(worker.print);

const worker = struct {
    pub fn onThreadStart() !void {
        std.debug.print("Thread starting\n", .{});
    }

    pub fn onThreadEnd() void {
        std.debug.print("Thread exiting\n", .{});
    }

    pub fn print() void {
        std.debug.print("Hello\n", .{});
    }
};
