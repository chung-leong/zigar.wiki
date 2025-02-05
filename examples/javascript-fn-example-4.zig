const std = @import("std");
const zigar = @import("zigar");

const ErrorSet = error{ Deadlock, Unexpected };
const Callback = fn () ErrorSet!i32;

fn none() ErrorSet!i32 {
    return error.Unexpected;
}

pub fn start() !void {
    try zigar.thread.use();
}

pub fn shutdown() void {
    zigar.thread.end();
}

var callback: *const Callback = &none;

pub fn setCallback(cb: ?*const Callback) void {
    zigar.function.release(callback);
    callback = cb orelse &none;
}

pub fn runCallback() !void {
    const thread = try std.Thread.spawn(.{}, runCallbackInThread, .{});
    thread.detach();
}

pub fn runCallbackInThread() void {
    if (callback()) |result| {
        std.debug.print("result = {d}\n", .{result});
    } else |err| {
        std.debug.print("error = {s}\n", .{@errorName(err)});
    }
}
