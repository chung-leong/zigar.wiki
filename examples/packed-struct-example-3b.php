<?php

$m = zigar_use(__DIR__ . '/packed-struct-example-3.zig');

$a = new $m->StructA(9);
$b = new $m->StructB(3);
print_r($a);
print_r($b);
