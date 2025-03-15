Zigar uses its built-in `build.zig` when compiling your Zig files. There are occasions when you
might need to customize the build settings. For instance, when you're employing third-party 
packages.

To obtain a copy of Zigar's `build.zig`, go to the directory where your Zig file is stored and run
one of the following commands:

```
npx node-zigar custom
```
```
npx rollup-plugin-zigar custom
```
```
npx zigar-loader custom
```

You can then make the necessary changes.

## Adding a package

Place dependent packages in the `imports` tuple. Example:

```zig
    const ziglua = b.dependency("ziglua", .{
        .target = target,
        .optimize = optimize,
    }).module("ziglua");
    const imports = [_]std.Build.Module.Import{
        .{ .name = "zigar", .module = zigar },
        .{ .name = "ziglua", .module = ziglua },
    };
```

## Adding a C source file

Call
[`addIncludePath`](https://ziglang.org/documentation/0.14.0/std/#std.Build.Step.Compile.addIncludePath)
to add directories holding expected header files. Call
[`addCSourceFile`](https://ziglang.org/documentation/0.14.0/std/#std.Build.Step.Compile.addCSourceFile)
to add the source file itself.

```zig
    lib.addIncludePath(.{ .path = "./libx/include" });
    lib.addCSourceFile(.{ .file = .{ .path = "./libx/src/main.c" }, .flags = &.{} });
```

## Fields in build-cfg.zig

    
    'omitFunctions', 'omitVariables',


* `eval_branch_quota`  
  Value provided to 
  [`@setEvalBranchQuota()`](https://ziglang.org/documentation/0.14.0/#setEvalBranchQuota) during 
  export. Corresponds to the [`evalBranchQuota`](Option-‣-evalBranchQuota) configuration option.
* `is_wasm`  
  Whether the target archecture is WebAssembly. 
* `max_memory`  
  The maximum amount of memory that the WebAssembly VM can use. Corresponds to the 
  [`maxMemory`](Option-‣-maxMemory) configuration option.
* `module_dir`  
  The full path to the parent directory of `module_path`.
* `module_name`  
  The name of the module, i.e. the name of the Zig file without the extension.
* `module_path`  
  The full path to the Zig file specified in the import statement (directly or indirectly through
[`sourceFiles`](Option-‣-sourceFiles)).
* `multithreaded`  
  Whether multithreading is enabled. Corresponds to the [`multithreaded`](Option-‣-multithreaded)
  configuration option.
* `omit_functions`  
  Whether functions are being exported. Corresponds to the [`omitFunctions`](Option-‣-omitFunctions)
  configuration option. 
* `omit_variables`  
  Whether variables are being exported. Corresponds to the [`omitVariables`](Option-‣-omitVariables)
  configuration option. 
* `output_path`  
  The full path to the .so, .dylib, or .dll. file being generated.
* `stack_size`  
  The size of the call stack in bytes.  Corresponds to the [`stackSize`](Option-‣-stackSize)
  configuration option.  
* `use_libc`  
  Whether the C standard library should be linked in. Corresponds to the
  [`useLibc`](Option-‣-useLibc) configuration option. Relevant only for compilation to WASM. 
* `zigar_src_path`  
  The full path to the directory holding Zigar's zig files.