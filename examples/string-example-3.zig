const std = @import("std");
pub const allocUpperString = std.ascii.allocUpperString;

pub const @"meta(zigar)" = struct {
    pub fn isDeclString(comptime T: anytype, comptime _: std.meta.DeclEnum(T)) bool {
        return true;
    }
};
