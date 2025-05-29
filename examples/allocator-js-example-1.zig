const std = @import("std");

var gpa = std.heap.DebugAllocator(.{}).init;
pub const allocator = gpa.allocator();

pub fn isAligned(ptr: *const anyopaque, alignment: usize) bool {
    return std.mem.isAligned(@intFromPtr(ptr), alignment);
}
