const std = @import("std");
const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

const ErrorSet = error{ OutOfMemory, Unexpected };
const Promise = zigar.function.Promise(ErrorSet![]const u8);

pub fn call(cb: *const fn (std.mem.Allocator, Promise) void) void {
    const promise = Promise.init(&allocator, callback);
    cb(allocator, promise);
}

fn callback(a: *std.mem.Allocator, payload: Promise.payload) void {
    if (payload) |s| {
        std.debug.print("received = {s}\n", .{s});
        a.free(s);
    } else |err| {
        std.debug.print("error = {s}\n", .{@errorName(err)});
    }
}
