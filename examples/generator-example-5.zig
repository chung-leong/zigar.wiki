const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const startup = work_queue.promisify(.startup);
pub const shutdown = work_queue.promisify(.shutdown);
pub const scanDir = work_queue.asyncify(worker.scanDir);

const worker = struct {
    pub fn scanDir(path: []const u8) !std.Io.Dir.Iterator {
        const dir = try std.fs.openDirAbsolute(path, .{ .iterate = true });
        return dir.iterate();
    }
};
