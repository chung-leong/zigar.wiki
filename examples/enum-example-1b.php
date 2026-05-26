<?php

$m = zigar_use(__DIR__ . '/enum-example-1.zig');

$m->print('dog');
$m->print(1);
try {
    $m->print('dingo');
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
