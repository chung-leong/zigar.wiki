[JavaScript](Configuration) | PHP

---
## Configuration file for node-zigar and bun-zigar

Node-zigar looks for `node-zigar.config.json` in the parent directories of a Zig file. The config
file is used during development only. You should omit it when deploying an app.

## Specifying options as GET variables

You can attach options to the path in `require` or `import` statements. Example:

```js
import { sha1 } from '../zig/sha1.zig?optimize=release-fast&embed-wasm=1';
```

Options specified in this manner take precedence. Names in kebab-case and snake_case, in addition
to camelCase ones, are recognized.

## Options for node-zigar, bun-zigar, zigar-loader, and rollup-plugin-zigar

* [build_dir](Option-‣-build_dir-ᴾᴴᴾ)
* [build_dir_size](Option-‣-build_dir_size-ᴾᴴᴾ)
* [cache_dir](Option-‣-cache_dir-ᴾᴴᴾ)
* [clean](Option-‣-clean-ᴾᴴᴾ)
* [eval_branch_quota](Option-‣-eval_branch_quota-ᴾᴴᴾ)
* [ignore_build_file](Option-‣-ignore_build_file-ᴾᴴᴾ)
* [multithreaded](Option-‣-multithreaded-ᴾᴴᴾ)
* [omit_functions](Option-‣-omit_functions-ᴾᴴᴾ)
* [omit_variables](Option-‣-omit_variables-ᴾᴴᴾ)
* [optimize](Option-‣-optimize-ᴾᴴᴾ)
* [quiet](Option-‣-quiet-ᴾᴴᴾ)
* [recompile](Option-‣-recompile-ᴾᴴᴾ)
* [use_libc](Option-‣-use_libc-ᴾᴴᴾ)
* [use_llvm](Option-‣-use_llvm-ᴾᴴᴾ)
* [use_redirection](Option-‣-use_redirection-ᴾᴴᴾ)
* [zig_args](Option-‣-zig_args-ᴾᴴᴾ)
* [zig_path](Option-‣-zig_path-ᴾᴴᴾ)


