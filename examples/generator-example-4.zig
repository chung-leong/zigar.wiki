const std = @import("std");
const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

const Generator = zigar.function.Generator(?[]const u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn splitSequence(text: []const u8, delimiter: []const u8, generator: Generator) !void {
    const text_copy = try allocator.dupe(u8, text);
    const delimiter_copy = try allocator.dupe(u8, delimiter);
    const thread = try std.Thread.spawn(.{}, generateSequence, .{
        text_copy,
        delimiter_copy,
        generator,
    });
    thread.detach();
}

fn generateSequence(text: []const u8, delimiter: []const u8, generator: Generator) void {
    defer allocator.free(text);
    defer allocator.free(delimiter);
    const iter = std.mem.splitSequence(u8, text, delimiter);
    generator.pipe(iter);
}
