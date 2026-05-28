const PrivateError = error{JustBeingEvil};

pub fn fail() !bool {
    return PrivateError.JustBeingEvil;
}
