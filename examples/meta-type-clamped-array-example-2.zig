const std = @import("std");

const Struct = struct {
    field: []const u8 = "hello",
};
pub const structure: Struct = .{};

const module = @This();
pub const @"meta(zigar)" = struct {
    pub fn isFieldClampedArray(comptime T: type, comptime name: std.meta.FieldEnum(T)) bool {
        return T == Struct and name == .field;
    }
};
