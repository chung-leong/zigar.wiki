pub fn getSquareRoot(number: f64) !f64 {
    if (number < 0) {
        return error.NegativeNumber;
    }
    return @sqrt(number);
}
