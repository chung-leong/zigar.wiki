<?php

$m = zigar_use(__DIR__ . '/bare-union-example-2.zig');

try {
    debug_zval_dump($m->getT(false)->number);
    debug_zval_dump($m->getT(true)->text->__string);
    debug_zval_dump($m->getB(false)->number);
    debug_zval_dump($m->getB(true)->text->__string);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
