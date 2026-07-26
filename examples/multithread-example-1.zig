const std = @import("std");

const zigar = @import("zigar");

const Callback = fn () void;

pub fn call(cb: *const Callback, promise: zig) !void {
    const thread = try std.Thread.spawn(.{}, run, .{cb});
    thread.detach();
}

fn run(cb: *const Callback) !void {
    std.debug.print("In new thread\n", .{});
    cb();
}

pub fn startup() !void {
    try zigar.thread.use();
}

pub fn shutdown() void {
    zigar.thread.end();
}
