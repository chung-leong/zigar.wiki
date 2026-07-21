<?php

$m = zigar_use(__DIR__ . '/vfs-example-1/module.zig');

$m->save("/php://filter/write=string.toupper/resource=php://output", "Ralph Wiggum");
