<?php

$m = zigar_use(__DIR__ . '/typed-array-example-3.zig');

$list = [];
for ($i = 1; $i <= 4; $i++) {
    $list[] = [ 1 * $i, 2 * $i, 3 * $i ];
}
$slice = new $m->Float32Vector3Slice($list);
print_r($slice);
print_r($slice->__typed_array); 
