const std = @import("std");
const zigar = @import("zigar");

const Promise = zigar.function.Promise(error{OutOfMemory}![]const u8);

pub fn getText(_: std.mem.Allocator, _: Promise) !void {
    return error.DingoAteMyBaby;
}
