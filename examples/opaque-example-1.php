<?php

$m = zigar_use(__DIR__ . '/opaque-example-1.zig');

$ctx = $m->startContext();
print_r($ctx);
$m->showContext($ctx);
