const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};

pub const shutdown = work_queue.promisify(.shutdown);
pub const sequence = work_queue.asyncify(ns.sequence);

const ns = struct {
    const Iterator = struct {
        current: usize = 0,
        total: usize,

        pub fn next(self: *@This()) ?usize {
            if (self.current >= self.total) return null;
            std.Thread.sleep(100 * 1000000); // pause for 100us
            self.current += 1;
            return self.current;
        }
    };

    pub fn sequence(len: usize) Iterator {
        return .{ .total = len };
    }
};
