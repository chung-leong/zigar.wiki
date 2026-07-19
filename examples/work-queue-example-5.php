<?php

$m = zigar_use(__DIR__ . '/work-queue-example-5.zig');

try {
    $m->startup(4);
} catch (Exception $e) {
    print_r($e);
}
