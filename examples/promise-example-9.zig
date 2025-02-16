const std = @import("std");
const zigar = @import("zigar");

const Error = error{ SaltInCoffee, CannotLoseWeight };
const Promise = zigar.function.Promise(Error!usize);
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

pub fn get1(promise: Promise) !void {
    const multipart_promise = try promise.partition(allocator, 10);
    for (0..10) |i| {
        multipart_promise.resolve(i);
    }
}

pub fn get2(promise: Promise) !void {
    const multipart_promise = try promise.partition(allocator, 10);
    for (0..10) |i| {
        multipart_promise.resolve(switch (i) {
            3 => error.SaltInCoffee,
            5 => error.CannotLoseWeight,
            else => i,
        });
    }
}
