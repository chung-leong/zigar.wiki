const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const getBeer = work_queue.promisify(worker.getBeer);
pub const getBeers = work_queue.asyncify(worker.getBeers);
pub const startup = work_queue.promisify(.startup);
pub const shutdown = work_queue.promisify(.shutdown);

const worker = struct {
    pub fn getBeer(allocator: std.mem.Allocator) ![]const u8 {
        std.Thread.sleep(100_000_000);
        return try allocator.dupe(u8, "Tatra mocne");
    }

    pub fn getBeers() BeerIterator {
        return .{};
    }

    const BeerIterator = struct {
        index: usize = 0,

        const list = [_][]const u8{ "Tyskie", "Żywiec", "Lech", "Okocim" };

        pub fn next(self: *@This(), allocator: std.mem.Allocator) !?[]const u8 {
            if (self.index >= list.len) return null;
            defer self.index += 1;
            std.Thread.sleep(500_000_000);
            return try allocator.dupe(u8, list[self.index]);
        }
    };
};
