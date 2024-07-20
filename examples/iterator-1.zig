const Range = struct {
    current: i32,
    end: i32,

    pub fn next(self: *@This()) ?i32 {
        if (self.current < self.end) {
            const value = self.current;
            self.current += 1;
            return value;
        } else {
            return null;
        }
    }
};

pub fn range(start: i32, end: i32) Range {
    return .{ .current = start, .end = end };
}
