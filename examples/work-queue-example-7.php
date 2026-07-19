<?php

$m = zigar_use(__DIR__ . '/work-queue-example-7.zig');

$m->startup(1);
try {
    $m->hello();
} finally {
    $m->shutdown();
}
