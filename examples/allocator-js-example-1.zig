const std = @import("std");

var gpa = std.heap.DebugAllocator(.{}).init;
pub const allocator = gpa.allocator();

pub fn isAligned(ptr: *const anyopaque, byte_align: usize) bool {
    return std.mem.isAligned(@intFromPtr(ptr), byte_align);
}
