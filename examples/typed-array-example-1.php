<?php

$m = zigar_use(__DIR__ . '/typed-array-example-1.zig');

$array = new $m->Int32Array4([ 1, 2, 3, 4 ]);
print_r($array->__typed_array);

$slice = new $m->Float32Slice((function() {
    for ($i = 0; $i < 10; $i++) {
        yield M_PI * $i;
    }
})());
print_r($slice->__typed_array);
