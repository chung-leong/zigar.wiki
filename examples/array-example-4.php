<?php

$m = zigar_use(__DIR__ . '/array-example-4.zig');

$array = $m->get4Big(50);
print_r($array);
print_r($array->__typed_array);
$array->__typed_array[3] = 1000;
print_r($array);
