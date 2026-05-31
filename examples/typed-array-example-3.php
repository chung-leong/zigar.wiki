<?php

$m = zigar_use(__DIR__ . '/typed-array-example-3.zig');

$slice = new $m->Float32Vector3Slice((function() {
    for ($i = 1; $i <= 4; $i++) {
        yield [ 1 * $i, 2 * $i, 3 * $i ];
    }
})());
print_r($slice);
print_r($slice->__typed_array); 
