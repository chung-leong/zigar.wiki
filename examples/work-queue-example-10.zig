const std = @import("std");

const zigar = @import("zigar");

pub fn printTypeNames() void {
    const T1 = zigar.thread.WorkQueue(ns).Promisified(ns.hello);
    const T2 = zigar.thread.WorkQueue(ns).Promisified(.shutdown);
    std.debug.print("{s}\n", .{@typeName(T1)});
    std.debug.print("{s}\n", .{@typeName(T2)});
}

const ns = struct {
    pub fn hello() void {
        std.Thread.sleep(500 * 1000000); // pause for half a second
        std.debug.print("Hello, world!", .{});
    }
};
