const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const shutdown = work_queue.promisify(.shutdown);
pub const decompress = work_queue.promisify(worker.decompress);

const worker = struct {
    pub fn decompress(src: std.Io.File, dest: std.Io.File) !usize {
        var read_buffer: [16 * 1024]u8 = undefined;
        var reader = src.reader(io, &read_buffer);
        var decompress_buffer: [std.compress.flate.max_window_len]u8 = undefined;
        var decompressor: std.compress.flate.Decompress = .init(&reader.interface, .gzip, &decompress_buffer);
        var write_buffer: [16 * 1024]u8 = undefined;
        var writer = dest.writer(io, &write_buffer);
        const len = try decompressor.reader.streamRemaining(&writer.interface);
        try writer.interface.flush();
        return len;
    }
};
