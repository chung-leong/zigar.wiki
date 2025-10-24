const c = @cImport({
    @cInclude("./vfs-example-1.c");
});

pub fn create(path: [:0]const u8, name: [:0]const u8) !void {
    var args = [_][*c]const u8{ "", path, name };
    if (c.main(args.len + 1, @ptrCast(&args)) != 0) return error.Unexpected;
}
