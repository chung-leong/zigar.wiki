const std = @import("std");
const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

pub fn start(threads: usize) !void {
    try zigar.thread.use();
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = threads,
    });
}

pub fn stop() void {
    work_queue.deinit();
    zigar.thread.end();
}

const Promise = zigar.function.PromiseOf(thread_ns.calcFactorial);

pub fn calcFactorial(n: u32, promise: Promise) !void {
    try work_queue.push(thread_ns.calcFactorial, .{n}, promise);
}

const thread_ns = struct {
    pub fn calcFactorial(n: u32) !u4096 {
        if (n == 0) return 1;
        var f: u4096 = n;
        var i = n - 1;
        while (i > 0) : (i -= 1) {
            f, const overflow_bit = @mulWithOverflow(f, i);
            if (overflow_bit != 0) return error.IntegerOverflow;
        }
        return f;
    }
};
