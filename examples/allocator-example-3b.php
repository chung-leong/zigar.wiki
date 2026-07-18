<?php

$m = zigar_use(__DIR__ . '/allocator-example-3.zig');

$m->call(function() {
    $string = 'Hello';
    $array = new Uint8Array(strlen($string));
    for ($i = 0; $i < strlen($string); $i++) {
        $array[$i] = ord($string[$i]);
    }
    return $array;
});
