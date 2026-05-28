<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

try {
    $m->fail(3);
} catch (Exception $e) {
    echo json_encode($e), "\n";
}
