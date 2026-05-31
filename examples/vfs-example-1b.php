<?php

$m = zigar_use(__DIR__ . '/vfs-example-1.zig');

$m->create("/php://filter/write=convert.base64-encode/resource=php://output", "Ralph Wiggum");
