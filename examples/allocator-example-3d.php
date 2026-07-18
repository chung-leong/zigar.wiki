<?php

$m = zigar_use(__DIR__ . '/allocator-example-3.zig');

$m->call(function($allocator) {
    $string = 'Hello';
    $buffer = $allocator->alloc(5);
    $array = new Uint8Array($buffer);
    for ($i = 0; $i < strlen($string); $i++) {
        $array[$i] = ord($string[$i]);
    }
    return $array;
});
