<?php

$m = zigar_use(__DIR__ . '/extern-union-example-1.zig');

try {
    debug_zval_dump($m->b->big_integer);
    debug_zval_dump($m->b->integer);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
