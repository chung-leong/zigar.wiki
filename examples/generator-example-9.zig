const std = @import("std");

const zigar = @import("zigar");

const Generator = zigar.function.Generator(?[]const u8, false);
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

const Response = struct {
    name: []u8,

    pub fn onResult(self: *@This(), arg: ?[]const u8) bool {
        if (arg) |text| {
            std.debug.print("{s}: {s}\n", .{ self.name, text });
            return true;
        } else {
            allocator.free(self.name);
            allocator.destroy(self);
            return false;
        }
    }
};

pub fn call(cb: *const fn (Generator) void) !void {
    const response = try allocator.create(Response);
    response.name = try allocator.dupe(u8, "Bart");
    const generator = Generator.init(response, Response.onResult);
    cb(generator);
}
