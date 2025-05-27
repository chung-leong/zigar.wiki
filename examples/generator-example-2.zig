const std = @import("std");

const zigar = @import("zigar");

const Generator = zigar.function.Generator(?error{OutOfMemory}![]u8, true);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getStrings(generator: Generator) !void {
    const thread = try std.Thread.spawn(.{}, generateStrings, .{generator});
    thread.detach();
}

fn generateStrings(generator: Generator) void {
    const a = generator.allocator;
    for (0..10) |i| {
        std.debug.print("generating item {d}\n", .{i});
        if (!generator.yield(std.fmt.allocPrint(a, "string {d}", .{i}))) break;
    } else generator.end();
}
