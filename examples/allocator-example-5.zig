const std = @import("std");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub const Avenger = struct {
    real_name: []const u8,
    superhero_name: []const u8,
    age: u32,
};

pub fn call(cb: *const fn (std.mem.Allocator) *const Avenger) void {
    const avenger = cb(allocator);
    std.debug.print("Real name: {s}\n", .{avenger.real_name});
    std.debug.print("Superhero name: {s}\n", .{avenger.superhero_name});
    std.debug.print("Age: {d}\n", .{avenger.age});
    allocator.free(avenger.real_name);
    allocator.free(avenger.superhero_name);
    allocator.destroy(avenger);
}
