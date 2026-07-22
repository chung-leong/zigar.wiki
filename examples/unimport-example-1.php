<?php

$m = zigar_use(__DIR__ . '/unimport-example-1.zig');
$m->__zigar->import(function($name, $type) {
    echo "$name = $type\n";
    return "duck_$name";
});

duck_hello();
$m->__zigar->unimport();
duck_hello();
