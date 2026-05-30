<?php

$m = zigar_use(__DIR__ . '/pointer-example-6.zig');

$array = new Uint8Array(5);
$m->setU8($array, 42);
print_r($array);
