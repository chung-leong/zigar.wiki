const std = @import("std");

pub fn print(reader: std.io.AnyReader) !void {
    const stdout = std.io.getStdOut();
    var fifo: std.fifo.LinearFifo(u8, .{ .Static = 4096 }) = .init();
    try fifo.pump(reader, stdout);
}
