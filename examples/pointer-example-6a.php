<?php

$m = zigar_use(__DIR__ . '/pointer-example-6.zig');

$buffer = new ArrayBuffer(5);
$m->setU8($buffer, 8);
print_r($buffer);
