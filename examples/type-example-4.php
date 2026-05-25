<?php

$m = zigar_use(__DIR__ . '/type-example-4.zig');

$p1 = new $m->PointI32(x: 45, y: -12);
print_r($p1);
$p2 = new $m->PointI64(x: 45, y: -12);
print_r($p2);
