const std = @import("std");

const Range = struct {
    current: i32,
    end: i32,

    pub fn next(self: *@This(), allocator: std.mem.Allocator) !?[]u8 {
        if (self.current < self.end) {
            defer self.current += 1;
            return try std.fmt.allocPrint(allocator, "{b}", .{self.current});
        } else {
            return null;
        }
    }
};

pub fn range(start: i32, end: i32) Range {
    return .{ .current = start, .end = end };
}
