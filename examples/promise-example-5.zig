const std = @import("std");
const zigar = @import("zigar");

const Promise = zigar.function.Promise([]const u8);

pub fn call(cb: *const fn (Promise) void) void {
    cb(.{ .ptr = null, .callback = &callback });
}

fn callback(_: ?*anyopaque, s: []const u8) void {
    std.debug.print("received = {s}\n", .{s});
}
