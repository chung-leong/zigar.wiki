const std = @import("std");
pub const utimes = std.c.futimes;

pub fn getStat(path: [:0]const u8) !std.c.Stat {
    const fd = try std.posix.open(path, .{}, 0);
    defer std.posix.close(fd);
    var info: std.c.Stat = undefined;
    if (std.c.fstat64(fd, &info) != 0) return error.UnableToSetTimes;
    return info;
}
