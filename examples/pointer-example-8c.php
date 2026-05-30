<?php

$m = zigar_use(__DIR__ . '/pointer-example-8.zig');

try {
    $m->ptr->__length = 11;
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
