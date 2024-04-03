Zigar uses a special `build.zig` when compiling your Zig files. There are occasions when you might
to customize the build settings. For instance, when you're employing third-party packages. 

Copy and paste the following code into a `build.zig` in the same directory as your Zig module 
(potentially alongside a `build.zig.zon`) and make the necessary changes: 

```zig
const std = @import("std");
const cfg = @import("./build-cfg.zig");

pub fn build(b: *std.Build) void {
    const target = b.standardTargetOptions(.{});
    const optimize = b.standardOptimizeOption(.{});
    const arch = if (@hasDecl(@TypeOf(target), "getCpuArch")) target.getCpuArch() else target.result.cpu.arch;
    const is_wasm = switch (arch) {
        .wasm32, .wasm64 => true,
        else => false,
    };
    const lib = b.addSharedLibrary(.{
        .name = cfg.module_name,
        .root_source_file = .{ .path = cfg.stub_path },
        .target = target,
        .optimize = optimize,
    });
    if (is_wasm) {
        lib.rdynamic = true;
        lib.wasi_exec_model = .reactor;
    }
    const imports = .{};
    if (@hasDecl(std.Build.Step.Compile, "addModule")) {
        // Zig 0.11.0
        lib.addModule("exporter", b.createModule(.{
            .source_file = .{ .path = cfg.exporter_path },
        }));
        lib.addModule("module", b.createModule(.{
            .source_file = .{ .path = cfg.module_path },
            .dependencies = &imports,
        }));
    } else if (@hasField(std.Build.Step.Compile, "root_module")) {
        // Zig 0.12.0
        lib.root_module.addImport("exporter", b.createModule(.{
            .root_source_file = .{ .path = cfg.exporter_path },
        }));
        lib.root_module.addImport("module", b.createModule(.{
            .root_source_file = .{ .path = cfg.module_path },
            .imports = &imports,
        }));
        if (is_wasm) {
            // WASM needs to be compiled as exe
            lib.kind = .exe;
            lib.linkage = .static;
            lib.entry = .disabled;
        }
    }
    if (cfg.use_libc) {
        lib.linkLibC();
    }
    const wf = b.addWriteFiles();
    wf.addCopyFileToSource(lib.getEmittedBin(), cfg.output_path);
    wf.step.dependOn(&lib.step);
    b.getInstallStep().dependOn(&wf.step);
}
```

## Adding a package

Place dependent packages in the `imports` tuple. Example:

```zig
    const ziglyph = b.dependency("ziglyph", .{
        .target = target,
        .optimize = optimize,
    });
    const imports = .{
        .{ .name = "ziglyph", .module = ziglyph.module("ziglyph") },
    };
```

## Adding a C source file

Call 
[`addIncludePath`](https://ziglang.org/documentation/master/std/#std.Build.Step.Compile.addIncludePath)
to add directories holding expected header files. Call 
[`addCSourceFile`](https://ziglang.org/documentation/master/std/#std.Build.Step.Compile.addCSourceFile)
to add the source file itself.

```zig
    lib.addIncludePath(.{ .path = "./libx/include" });
    lib.addCSourceFile(.{ .file = .{ .path = "./libx/src/main.c" }, .flags = &.{} });
```

## Fields in build-cfg.zig

* [output_path](#output_path)
* [module_name](#module_name)
* [module_path](#module_path)
* [module_dir](#module_dir)
* [exporter_path](#exporter_path)
* [stub_path](#stub_path)
* [use_libc](#use_libc)

### output_path

The full path to the .so, .dylib, or .dll. file being generated.

### module_name

The name of the module, i.e. the name of the Zig file without the extension.

### module_path

The full path to the Zig file specified in the import statement (directly or indirectly through
[`sourceFiles`](Configuration#sourcefiles)).

### module_dir

The full path to the parent directory of `module_path`. 

### exporter_path

The full path to the Zigar exporter.

### stub_path

The full path to the Zigar module entry point.

### use_libc

Whether the C standard library should be linked in. Corresponds to the 
[`useLibc`](Configuration#uselibc) configuration option. Relevant only for compilation to WASM. 
Always `true` for node-zigar.
