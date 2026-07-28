const c = @import("c");
pub const fopen = c.fopen;
pub const fclose = c.fclose;
pub const fwrite = c.fwrite;

pub const PtrVoid = *anyopaque;
