<?php

$m = zigar_use(__DIR__ . '/vector-example-1.zig');

$v1 = new $m->Vector([ 0.5, 1, 0 ]);
$v2 = new $m->Vector([ 3, -4, 9 ]);

$p1 = $m->dot($v1, $v2);
echo "dot product = $p1\n";
$p2 = $m->cross($v1, $v2);
echo "cross product = [ ", implode(", ", (array) $p2), " ]\n";
