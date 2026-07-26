const std = @import("std");

const zigar = @import("zigar");

const Callback = fn () void;

pub fn call(cb: *const Callback, promise: zigar.function.Promise(bool)) !void {
    const thread = try std.Thread.spawn(.{}, run, .{ cb, promise });
    thread.detach();
}

fn run(cb: *const Callback, promise: zigar.function.Promise(bool)) !void {
    std.debug.print("In new thread\n", .{});
    cb();
    promise.resolve(true);
    std.debug.print("Promise resolved\n", .{});
}

pub fn startup() !void {
    try zigar.thread.use();
}

pub fn shutdown() void {
    zigar.thread.end();
}
