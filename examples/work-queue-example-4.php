<?php

$m = zigar_use(__DIR__ . '/work-queue-example-4.zig');

try {
    $m->startup(4);
} catch (Exception $e) {
    echo "$e\n";
}
