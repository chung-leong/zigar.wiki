const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};
var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub fn startup(num_threads: usize) !void {
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = num_threads,
    });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    work_queue.deinitAsync(promise);
}

pub const hello = work_queue.promisify(worker.hello);
pub const world = work_queue.promisify(worker.world);

const worker = struct {
    pub fn hello(name: []const u8) void {
        std.debug.print("Hello, {s}!\n", .{name});
    }

    pub fn world() void {
        std.debug.print("The world is yours!\n", .{});
    }
};
