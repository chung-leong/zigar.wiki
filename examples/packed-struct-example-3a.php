<?php

$m = zigar_use(__DIR__ . '/packed-struct-example-3.zig');

$a = new $m->StructA(apple: true, durian: true);
$b = new $m->StructB(agnieszka: true, basia: true);
debug_zval_dump((int) $a);
debug_zval_dump((int) $b);
debug_zval_dump($a == 9);
debug_zval_dump($b == 3);
