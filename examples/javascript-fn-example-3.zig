const std = @import("std");
const zigar = @import("zigar");

const ErrorSet = error{ Deadlock, Unexpected };
const Callback = fn () ErrorSet!i32;

fn none() ErrorSet!i32 {
    return error.Unexpected;
}

var callback: *const Callback = &none;

pub fn setCallback(cb: ?*const Callback) void {
    zigar.function.release(callback);
    callback = cb orelse &none;
}

pub fn runCallback() void {
    if (callback()) |result| {
        std.debug.print("result = {d}\n", .{result});
    } else |err| {
        std.debug.print("error = {s}\n", .{@errorName(err)});
    }
}
