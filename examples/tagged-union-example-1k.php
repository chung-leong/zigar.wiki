<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

foreach ([$m->a, $m->b, $m->c, $m->d] as $number) {
    if ($number == 'integer') {
        debug_zval_dump($number->integer);
    } else if ($number == 'big_integer') {
        debug_zval_dump($number->big_integer);
    } else if ($number == 'decimal') {
        debug_zval_dump($number->decimal);
    } else if ($number == 'complex') {
        debug_zval_dump($number->complex);
    }
}
