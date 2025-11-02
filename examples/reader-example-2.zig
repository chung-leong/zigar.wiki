const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};

pub fn startup() !void {
    try work_queue.init(.{ .allocator = gpa.allocator() });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    work_queue.deinitAsync(promise);
}

pub fn print(
    reader: std.io.AnyReader,
    promise: zigar.function.PromiseOf(thread_ns.print),
) !void {
    try work_queue.push(thread_ns.print, .{reader}, promise);
}

const thread_ns = struct {
    pub fn print(reader: std.io.AnyReader) !void {
        const stdout = std.io.getStdOut();
        var fifo: std.fifo.LinearFifo(u8, .{ .Static = 4096 }) = .init();
        try fifo.pump(reader, stdout);
    }
};
