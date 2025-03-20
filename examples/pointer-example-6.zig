pub fn setU8(array: []u8, value: u8) void {
    for (array) |*element_ptr| {
        element_ptr.* = value;
    }
}
