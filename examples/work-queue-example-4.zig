const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};

pub fn startup(num_threads: usize) !void {
    try work_queue.init(.{
        .n_jobs = num_threads,
        .thread_start_params = .{true},
    });
    try work_queue.wait();
}

const ns = struct {
    pub fn onThreadStart(do_the_impossible: bool) !void {
        if (do_the_impossible) return error.Failure;
    }
};
