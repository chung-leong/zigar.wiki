const std = @import("std");
const zigar = @import("zigar");

pub const zigAllocator = zigar.mem.getDefaultAllocator();

pub fn dupe(allocator: std.mem.Allocator, s: []const u8) ![]const u8 {
    return try allocator.dupe(u8, s);
}

pub var text_ptr: ?[]const u8 = null;

pub fn print() void {
    std.debug.print("text = {?s}\n", .{text_ptr});
}
