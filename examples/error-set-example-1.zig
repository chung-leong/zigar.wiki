pub const FileOpenError = error{
    AccessDenied,
    OutOfMemory,
    FileNotFound,
};

pub const AllocationError = error{
    OutOfMemory,
};

pub fn fail(reason: u32) !bool {
    return switch (reason) {
        1 => FileOpenError.AccessDenied,
        2 => FileOpenError.OutOfMemory,
        3 => FileOpenError.FileNotFound,
        else => false,
    };
}
