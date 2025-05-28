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

pub fn decompress(
    reader: std.io.AnyReader,
    writer: std.io.AnyWriter,
    promise: zigar.function.PromiseOf(thread_ns.decompress),
) !void {
    try work_queue.push(thread_ns.decompress, .{ reader, writer }, promise);
}

const thread_ns = struct {
    pub fn decompress(reader: std.io.AnyReader, writer: std.io.AnyWriter) !void {
        var buffer = std.io.bufferedReader(reader);
        var xz = try std.compress.xz.decompress(gpa.allocator(), buffer.reader());
        defer xz.deinit();
        var fifo: std.fifo.LinearFifo(u8, .{ .Static = 4096 }) = .init();
        try fifo.pump(xz.reader(), writer);
    }
};
