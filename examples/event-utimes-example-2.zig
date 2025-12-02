const std = @import("std");

pub fn setTimes(path: [:0]const u8, times: ?*[2]std.c.timeval) !void {
    const fd = try std.posix.open(path, .{}, 0);
    defer std.posix.close(fd);
    if (std.c.futimes(fd, times) != 0) return error.UnableToSetTimes;
}
