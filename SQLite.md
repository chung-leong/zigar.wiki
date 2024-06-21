## Creating the app

We'll start by creating an Electron-Vite boilerplate app:
```sh
npm create @quick-start/electron@latest
```
```
Need to install the following packages:
@quick-start/create-electron@1.0.23
Ok to proceed? (y)
✔ Project name: … sqlite
✔ Select a framework: › react
✔ Add TypeScript? … [No] / Yes
✔ Add Electron updater plugin? … [No] / Yes
✔ Enable Electron download mirror proxy? … [No] / Yes
```

We'll then add the node-zigar module:
```sh
cd sqlite
npm install
npm install node-zigar
```

After that we'll install [zig-sqlite](https://github.com/vrischmann/zig-sqlite), a Zig package that
provides a wrapper around the SQLite C API. As there is currently no central repository for Zig
packages, you'll need to obtain zig-sqlite from the source. First, go to the
[project's Github page](https://github.com/vrischmann/zig-sqlite). Click on the SHA of the last
commit:

![Github - zig-sqlite](images/github-zig-sqlite-page-1.png)

Then click the "Browse files" button:

![Github - zig-sqlite](images/github-zig-sqlite-page-2.png)

Then click the "Code" button, right-click on "Download ZIP", and select "Copy link address":

![Github - zig-sqlite](images/github-zig-sqlite-page-3.png)

Go back to the terminal, create the sub-directory `zig`, and cd to it:
```sh
mkdir zig
cd zig
```

Create an empty `build.zig`:
```sh
touch build.zig
```

Enter "zig fetch --save " then paste the copied URL and press ENTER:
```
zig fetch --save https://github.com/vrischmann/zig-sqlite/archive/91e5fedd15c5ea3cb42ccceefb3d0f4bb9bad68f.zip
```

That'll fetch the package and create a `build.zig.zon` listing it as a dependency. We'll then fill
in `build.zig`:
```zig
const std = @import("std");
const cfg = @import("./build-cfg.zig");

pub fn build(b: *std.Build) void {
    const target = b.standardTargetOptions(.{});
    const optimize = b.standardOptimizeOption(.{});
    const lib = b.addSharedLibrary(.{
        .name = cfg.module_name,
        .root_source_file = .{ .cwd_relative = cfg.stub_path },
        .target = target,
        .optimize = optimize,
    });
    const sqlite = b.dependency("sqlite", .{
        .target = target,
        .optimize = optimize,
    });
    const imports = .{
        .{ .name = "sqlite", .module = sqlite.module("sqlite") },
    };
    const mod = b.createModule(.{
        .root_source_file = .{ .cwd_relative = cfg.module_path },
        .imports = &imports,
    });
    mod.addIncludePath(.{ .cwd_relative = cfg.module_dir });
    lib.root_module.addImport("module", mod);
    if (cfg.use_libc) {
        lib.linkLibC();
    }
    const wf = b.addWriteFiles();
    wf.addCopyFileToSource(lib.getEmittedBin(), cfg.output_path);
    wf.step.dependOn(&lib.step);
    b.getInstallStep().dependOn(&wf.step);
}
```
