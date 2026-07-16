<?php

$m = zigar_use(__DIR__ . '/function-example-5.zig');

try {
    $m->buy("record");
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
