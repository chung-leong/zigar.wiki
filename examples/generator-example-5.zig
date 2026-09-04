const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const startup = work_queue.promisify(.startup);
pub const shutdown = work_queue.promisify(.shutdown);
pub const scanDir = work_queue.asyncify(worker.scanDir);

const worker = struct {
    const Iterator = struct {
        iter: std.Io.Dir.Iterator,

        pub fn next(self: *@This()) !?std.Io.Dir.Entry {
            return self.iter.next(io);
        }
    };

    pub fn scanDir(path: []const u8) !Iterator {
        std.debug.print("path = {s}\n", .{path});
        const dir = try std.Io.Dir.openDirAbsolute(io, path, .{ .iterate = true });
        // we can't export std.Io.Dir.Entry directly because its next() requires an io
        return .{ .iter = dir.iterate() };
    }
};
