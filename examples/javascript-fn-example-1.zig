const std = @import("std");

pub const Callback = fn (i32, []const u8) void;

pub fn setCallback(_: ?*const Callback) void {}
