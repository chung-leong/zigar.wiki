<?php

$m = zigar_use(__DIR__ . '/pointer-example-3.zig');

echo "{$m->int_ptr}\n";
$m->int_ptr->{'*'} = 555;
echo "{$m->int_ptr}\n";
