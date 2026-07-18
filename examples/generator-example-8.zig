const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

const Avenger = struct {
    real_name: []const u8,
    superhero_name: []const u8,
    age: u32,

    fn deinit(self: *const @This(), a: std.mem.Allocator) void {
        a.free(self.real_name);
        a.free(self.superhero_name);
        a.destroy(self);
    }
};
const ErrorSet = error{Unexpected};
const Generator = zigar.function.Generator(?ErrorSet!*const Avenger, false);

pub fn call(cb: *const fn (std.mem.Allocator, Generator) void) void {
    const generator = Generator.init(&gpa, callback);
    cb(allocator, generator);
}

fn callback(ptr: *@TypeOf(gpa), payload: Generator.payload) bool {
    std.debug.assert(ptr == &gpa);
    if (payload == null) return false;
    if (payload.?) |avenger| {
        defer avenger.deinit(allocator);
        std.debug.print("real_name = {s}, superhero_name = {s}, age = {d}\n", .{
            avenger.real_name,
            avenger.superhero_name,
            avenger.age,
        });
        return true;
    } else |err| {
        std.debug.print("error = {s}\n", .{@errorName(err)});
        return false;
    }
}
