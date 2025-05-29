pub const Avenger = struct {
    real_name: []const u8,
    superhero_name: []const u8,
    age: u32,
};

pub const spiderman: Avenger = .{
    .real_name = "Peter Parker",
    .superhero_name = "Spiderman",
    .age = 17,
};
