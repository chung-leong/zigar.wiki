<?php

$m = zigar_use(__DIR__ . '/bare-union-example-1.zig', [
    'optimize' => 'ReleaseSmall'
]);

try {
    debug_zval_dump($m->b->big_integer);
    debug_zval_dump($m->b->integer);
    debug_zval_dump($m->b->decimal);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
