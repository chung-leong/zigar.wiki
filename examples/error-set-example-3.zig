const PrivateError = error{JustBeingEvil};

pub fn fail() anyerror!bool {
    return PrivateError.JustBeingEvil;
}
