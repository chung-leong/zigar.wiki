const std = @import("std");
const zigar = @import("zigar");

const Promise = zigar.function.Promise(error{OutOfMemory}![]const u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getText(a: std.mem.Allocator, promise: Promise) !void {
    const thread = try std.Thread.spawn(.{}, returnText, .{ a, promise });
    thread.detach();
}

fn returnText(a: std.mem.Allocator, promise: Promise) void {
    promise.resolve(a.dupe(u8, "Hello world"));
}
