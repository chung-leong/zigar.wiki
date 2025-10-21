const c = @cImport({
    @cInclude("stdio.h");
});

pub fn scan() ?struct {
    first: i32,
    second: i32,
    third: f64,
} {
    var num1: i32 = undefined;
    var num2: i32 = undefined;
    var num3: f64 = undefined;
    if (c.scanf("%d, %d, %lf", &num1, &num2, &num3) != 3) return null;
    return .{ .first = num1, .second = num2, .third = num3 };
}
