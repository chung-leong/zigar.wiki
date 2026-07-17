const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

const ErrorSet = error{ OutOfMemory, Unexpected };
const Promise = zigar.function.Promise(ErrorSet![]const u8);

pub fn call(cb: *const fn (std.mem.Allocator, Promise) void) void {
    const promise = Promise.init(&gpa, callback);
    cb(allocator, promise);
}

fn callback(ptr: *@TypeOf(gpa), payload: Promise.payload) void {
    std.debug.assert(ptr == &gpa);
    if (payload) |s| {
        std.debug.print("received = {s}\n", .{s});
        allocator.free(s);
    } else |err| {
        std.debug.print("error = {s}\n", .{@errorName(err)});
    }
}
