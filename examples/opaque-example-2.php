<?php

$m = zigar_use(__DIR__ . '/opaque-example-2.zig');

$ctx = $m->startContext();
gc_collect_cycles();
$m->showContext($ctx);
