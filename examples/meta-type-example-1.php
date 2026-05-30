<?php

$m = zigar_use(__DIR__ . '/meta-type-example-1.zig');

print_r([
    'string' => $m->string,
    'clamped_array' => $m->clamped_array,
    'typed_array' => $m->typed_array,
    'plain' => $m->plain,
]);
