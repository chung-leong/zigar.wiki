const std = @import("std");

const zigar = @import("zigar");

const Error = error{ DingoAteMyBaby, SomeoneFartedInYourGeneralDirection };

const Promise = zigar.function.Promise(Error![]const u8);

pub fn call(cb: *const fn (Promise) void) void {
    cb(.{ .ptr = null, .callback = &callback });
}

fn callback(_: ?*anyopaque, result: Error![]const u8) void {
    if (result) |str| {
        std.debug.print("received = {s}\n", .{str});
    } else |err| {
        std.debug.print("error = {}\n", .{err});
    }
}
