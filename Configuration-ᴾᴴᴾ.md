[JavaScript](Configuration) | PHP

---
Zigar's configuration parameters can be set in `php.ini`:

```ini
; ...

[zigar]
zigar.build_dir_size = 8589934592
zigar.event_loop = revolt
zigar.recompile = Off
```

You can override parameters set in `php.ini` by passing an options array to the extension's
[top level functions](Top-level-functions-ᴾᴴᴾ):

```php
<?php

$targets = [
    [ 'platform' => 'linux', 'arch' => 'x64' ],
    [ 'platform' => 'linux', 'arch' => 'arm64' ],
    [ 'platform' => 'darwin', 'arch' => 'arm64' ],
    [ 'platform' => 'win32', 'arch' => 'x64' ],
];
foreach ($targets as $options) {
    zigar_compile(__DIR__ . '/../zig/hash.zig', $options);
}
```

* [arch](Option-‣-arch-ᴾᴴᴾ)
* [build_dir](Option-‣-build_dir-ᴾᴴᴾ)
* [build_dir_size](Option-‣-build_dir_size-ᴾᴴᴾ)
* [cache_dir](Option-‣-cache_dir-ᴾᴴᴾ)
* [clean](Option-‣-clean-ᴾᴴᴾ)
* [eval_branch_quota](Option-‣-eval_branch_quota-ᴾᴴᴾ)
* [event_loop](Option-‣-event_loop-ᴾᴴᴾ)
* [ignore_build_file](Option-‣-ignore_build_file-ᴾᴴᴾ)
* [module_rel_path](Option-‣-module_rel_path-ᴾᴴᴾ)
* [multithreaded](Option-‣-multithreaded-ᴾᴴᴾ)
* [omit_functions](Option-‣-omit_functions-ᴾᴴᴾ)
* [omit_variables](Option-‣-omit_variables-ᴾᴴᴾ)
* [optimize](Option-‣-optimize-ᴾᴴᴾ)
* [platform](Option-‣-platform-ᴾᴴᴾ)
* [quiet](Option-‣-quiet-ᴾᴴᴾ)
* [recompile](Option-‣-recompile-ᴾᴴᴾ)
* [use_libc](Option-‣-use_libc-ᴾᴴᴾ)
* [use_llvm](Option-‣-use_llvm-ᴾᴴᴾ)
* [use_redirection](Option-‣-use_redirection-ᴾᴴᴾ)
* [zig_args](Option-‣-zig_args-ᴾᴴᴾ)
* [zig_path](Option-‣-zig_path-ᴾᴴᴾ)
