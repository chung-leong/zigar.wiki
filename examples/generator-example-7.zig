const std = @import("std");

const zigar = @import("zigar");

const Generator = zigar.function.Generator(?u32, false);

pub fn call(cb: *const fn (Generator) void) void {
    cb(.{ .ptr = null, .callback = &callback });
}

fn callback(_: ?*anyopaque, payload: ?u32) bool {
    if (payload) |num| {
        std.debug.print("received = {d}\n", .{num});
        return num < 3;
    } else {
        return false;
    }
}
