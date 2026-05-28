<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

try {
    $m->fail(2);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
    debug_zval_dump($e == $m->FileOpenError->OutOfMemory);
}
