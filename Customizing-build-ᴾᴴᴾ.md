[JavaScript](Customizing-build) | PHP

---
Zigar uses its built-in `build.zig` when compiling your Zig files. There are occasions when you
might need to customize the build settings. For instance, when you're employing third-party 
packages.

Starting from version 0.14.2, you no longer need to override the whole file if you just need to
import a package or add a C source file. You can use `build.extra.zig` instead.

A barebone `build.extra.zig` looks like this:

```zig
const std = @import("std");

pub fn getImports(b: *std.Build, args: anytype) []const std.Build.Module.Import {
    _ = b;
    _ = args;
    // args contains the following:
    //
    //     library: *std.Build.Step.Compile,
    //     target: std.Build.ResolvedTarget,
    //     optimize: std.builtin.OptimizeMode,
    return &.{};
}

pub fn getCSourceFiles(b: *std.Build, args: anytype) []const []const u8 {
    _ = b;
    _ = args;
    // args contains the following:
    //
    //     library: *std.Build.Step.Compile,
    //     module: *std.Build.Module,
    //     target: std.Build.ResolvedTarget,
    //     optimize: std.builtin.OptimizeMode,
    return &.{};
}

pub fn getIncludePaths(b: *std.Build, args: anytype) []const []const u8 {
    _ = b;
    _ = args;
    // args contains the following:
    //
    //     library: *std.Build.Step.Compile,
    //     module: *std.Build.Module,
    //     target: std.Build.ResolvedTarget,
    //     optimize: std.builtin.OptimizeMode,
    return &.{};
}
```

As their names suggest, one function is used to add imports while the others are used to add C
files and include paths respectively.

The functions are inlined into `build()` in `build.zig`. This means it's perfectly legal to return
a pointer to a local variable.

## Adding a package

```zig
const std = @import("std");

pub fn getImports(b: *std.Build, args: anytype) []const std.Build.Module.Import {
    const ziglua = b.dependency("ziglua", .{
        .target = args.target,
        .optimize = args.optimize,
    }).module("ziglua");
    return &.{
        .{ .name = "ziglua", .module = ziglua },
    };
}
```

## Adding a C source file

```zig
const std = @import("std");

pub fn getCSourceFiles(_: *std.Build, _: anytype) []const []const u8 {
    args.library.addIncludePath(.{ .path =  });
    return &.{
        "libx/src/main.c",
    };
}

pub fn getIncludePaths(b: *std.Build, args: anytype) []const []const u8 {
    return &.{
        "libx/include",
    };
}
```

Paths are relative to the directory holding the root Zig file.

You can also call 
[addCSourceFile](https://ziglang.org/documentation/0.15.2/std/#std.Build.Step.Compile.addCSourceFile)
directly if you need to set compiler flags:

```zig
    args.library.addCSourceFile(.{ 
      .file = .{ .cwd_relative = cfg.module_dir ++ "libx/src/main.c" }
      .flags = &.{"-std=c89"} 
    });
```

## Build configuration: build.cfg.zig

Zigar uses a file called `build.cfg.zig` to communicate its settings to `build.zig`. You can import 
it in `build.extra.zig` if you need them for some reason:

```zig
const cfg = @import("build.cfg.zig");
```

It has the following decls:

* `c_header_path`  
  The full path to `build.extra.h`, a file used to import C header files.
* `eval_branch_quota`  
  Value provided to 
  [@setEvalBranchQuota()](https://ziglang.org/documentation/0.15.2/#setEvalBranchQuota) during 
  export. Corresponds to the [evalBranchQuota](Option-‣-evalBranchQuota) configuration option.
* `is_wasm`  
  Whether the target archecture is WebAssembly. 
* `max_memory`  
  The maximum amount of memory that the WebAssembly VM can use. Corresponds to the 
  [maxMemory](Option-‣-maxMemory) configuration option.
* `module_dir`  
  The full path to the parent directory of `module_path` (with trailing slash).
* `module_name`  
  The name of the module, i.e. the name of the Zig file without the extension.
* `module_path`  
  The full path to the Zig file specified in the import statement (directly or indirectly through
[modules](Options-‣-modules)).
* `multithreaded`  
  Whether multithreading is enabled. Corresponds to the [multithreaded](Option-‣-multithreaded)
  configuration option.
* `omit_functions`  
  Whether functions are being exported. Corresponds to the [omitFunctions](Option-‣-omitFunctions)
  configuration option. 
* `omit_variables`  
  Whether variables are being exported. Corresponds to the [omitVariables](Option-‣-omitVariables)
  configuration option. 
* `output_path`
  The full path to the .so, .dylib, or .dll. file being generated.
* `pdb_path`
  The full path to the .pdb file (Windows debug information).
* `stack_size`  
  The size of the call stack in bytes.  Corresponds to the [stackSize](Option-‣-stackSize)
  configuration option.  
* `use_libc`  
  Whether the C standard library should be linked in. Corresponds to the
  [useLibc](Option-‣-useLibc) configuration option. Relevant only for compilation to WASM. 
* `use_llvm`  
  Whether llvm should be used as the compiler backend.
* `use_redirection`  
  Whether IO redirection is enabled.
* `use_pthread_emulation`  
  Wheter pthread emulation is enabled.
* `zigar_src_path`  
  The full path to the directory holding Zigar's zig files.

## Overriding builtin process

When a file named `build.zig` is present in the same directory as the Zig file being compiled and 
it's not empty, Zigar will use it to build the module in lieu of its own build file. There's no 
real reason to do this since you can accomplish what you want to do with `build.extra.zig` in all
imaginable situations.

The file might need to be present just to keep Zig's built-in package manager happy. If it's empty. 
it'll be ignored. A `build.zig` containing only Zig code comments is considered empty.
