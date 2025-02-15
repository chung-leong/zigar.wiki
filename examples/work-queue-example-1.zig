const std = @import("std");
const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};
var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub fn startup(num_threads: usize) !void {
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = num_threads,
    });
}

pub fn shutdown() !void {
    work_queue.deinit();
}

pub fn hello(name: []const u8, promise: zigar.function.PromiseOf(ns.hello)) !void {
    const name_copy = try allocator.dupe(u8, name);
    try work_queue.push(ns.hello, .{name_copy}, promise);
}

pub fn world(promise: zigar.function.PromiseOf(ns.world)) !void {
    try work_queue.push(ns.world, .{}, promise);
}

const ns = struct {
    pub fn hello(name: []const u8) void {
        defer allocator.free(name);
        std.debug.print("Hello, {s}!\n", .{name});
    }

    pub fn world() void {
        std.debug.print("The world is yours!\n", .{});
    }
};
