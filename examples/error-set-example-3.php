<?php

$m = zigar_use(__DIR__ . '/error-set-example-3.zig');

try {
    $m->fail();
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
