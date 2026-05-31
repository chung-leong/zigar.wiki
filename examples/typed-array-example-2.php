<?php

$m = zigar_use(__DIR__ . '/typed-array-example-2.zig');

$vector = new $m->Float32Vector4([ 1, 2, 3, 4 ]);
print_r($vector->__typed_array);
