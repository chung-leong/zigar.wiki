<?php

$m = zigar_use(__DIR__ . '/data-type-example-2.zig');

$line = new $m->Line([
    'p1' => [ 'x' => 0, 'y' => 0 ],
    'p2' => [ 'x' => 1, 'y' => 1 ],
]);
print_r($line);
print_r($line->p1);
print_r($line->p2);
