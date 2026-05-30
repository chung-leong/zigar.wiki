<?php

$m = zigar_use(__DIR__ . '/meta-type-example-2.zig');

print_r([
    'string' => $m->string,
    'typed_array' => $m->typed_array,
]);
