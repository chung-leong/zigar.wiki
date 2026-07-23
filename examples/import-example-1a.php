<?php

$m = zigar_use(__DIR__ . '/import-example-1.zig');
$m->__zigar->import(function($name, $type) {
    echo "$name = $type\n";
    return "donut_$name";
});

echo donut_pi, "\n";
donut_hello();
