const zigar = @import("zigar");

fn test1() !i32 {
    return 1234;
}

fn test2(promise: zigar.function.Promise(bool)) void {
    promise.resolve(true);
}

pub fn returnI32(promise: zigar.function.PromiseOf(test1)) void {
    promise.resolve(test1());
}

pub fn returnBool(promise: zigar.function.PromiseOf(test2)) void {
    test2(promise);
}
