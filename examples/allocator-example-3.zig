const std = @import("std");

var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

pub fn call(cb: *const fn (std.mem.Allocator) []const u8) void {
    const str = cb(allocator);
    std.debug.print("string = {s}\n", .{str});
    allocator.free(str);
}
