const std = @import("std");

const zigar = @import("zigar");

const Generator = zigar.function.Generator(?[]const u8, false);

pub fn call(cb: *const fn (Generator) void) void {
    cb(.{ .ptr = null, .callback = &callback });
}

fn callback(_: ?*anyopaque, payload: ?[]const u8) bool {
    if (payload) |s| {
        std.debug.print("received = {s}\n", .{s});
        return true;
    } else {
        return false;
    }
}
