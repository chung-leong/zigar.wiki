const std = @import("std");
const zigar = @import("zigar");

const Promise = zigar.function.Promise([]const u8);
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

const Response = struct {
    name: []u8,

    pub fn onResult(self: *@This(), text: []const u8) void {
        std.debug.print("{s}: {s}\n", .{ self.name, text });
        allocator.free(self.name);
        allocator.destroy(self);
    }
};

pub fn call(cb: *const fn (Promise) void) !void {
    const response = try allocator.create(Response);
    response.name = try allocator.dupe(u8, "Bart");
    const promise = Promise.init(response, Response.onResult);
    cb(promise);
}
