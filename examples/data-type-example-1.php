<?php

$m = zigar_use(__DIR__ . '/data-type-example-1.zig');

print_r(new $m->Uint32(0x01ff));
print_r(new $m->Point(x: 0, y: 0));
print_r(new $m->Float32Array([ 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12 ]));
