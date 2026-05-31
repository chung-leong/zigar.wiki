<?php

$m = zigar_use(__DIR__ . '/clamped-array-example-1.zig');

$pixels = new $m->Pixels([ [ 127, 127, 127, 127 ], [ 0, 0, 0, 0 ] ]);
echo "Typed array:\n";
print_r($pixels->__typed_array);
echo "Clamped array:\n";
print_r($pixels->__clamped_array);
$pixels->__clamped_array[0] = 257;
$pixels->__clamped_array[1] = -5;
$pixels->__clamped_array[2] = 88;
echo "Pixels afterward:\n";
print_r($pixels);
