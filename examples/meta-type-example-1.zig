const std = @import("std");

pub const string: []const u8 = "Hello";
pub const typed_array = string;
pub const clamped_array = string;
pub const plain = string;

const module = @This();
pub const @"meta(zigar)" = struct {
    pub fn isDeclString(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .string;
    }

    pub fn isDeclClampedArray(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .clamped_array;
    }

    pub fn isDeclTypedArray(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .typed_array;
    }

    pub fn isDeclPlain(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .plain;
    }
};
