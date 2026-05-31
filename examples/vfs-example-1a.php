<?php

$m = zigar_use(__DIR__ . '/vfs-example-1.zig');

$m->create("/php://output", "Ralph Wiggum");
