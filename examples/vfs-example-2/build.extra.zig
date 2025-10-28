const std = @import("std");

const cfg = @import("build.cfg.zig");

pub fn getCSourceFiles(_: *std.Build, args: anytype) []const []const u8 {
    args.library.addCSourceFile(.{
        .file = .{ .cwd_relative = cfg.module_dir ++ "main.c" },
        .flags = &.{"-Dmain=c_main"},
    });
    return &.{};
}
