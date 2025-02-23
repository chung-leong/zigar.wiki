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

const Generator = zigar.function.GeneratorOf(thread_ns.scanDir);

pub fn scanDir(path: []const u8, generator: Generator) !void {
    try work_queue.push(thread_ns.scanDir, .{path}, generator);
}

const thread_ns = struct {
    pub fn scanDir(path: []const u8) !std.fs.Dir.Iterator {
        const dir = try std.fs.openDirAbsolute(path, .{ .iterate = true });
        return dir.iterate();
    }
};
