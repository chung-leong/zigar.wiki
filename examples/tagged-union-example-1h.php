<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

debug_zval_dump($m->v->big_integer);
debug_zval_dump($m->v->integer);
try {
    $m->v->integer = 1234;
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
