<?php

$m = zigar_use(__DIR__ . '/promise-example-4.zig');

try {
    $m->start(4);
    $f = $m->calcFactorial(500);
    echo "$f\n";
} finally {
    $m->stop();
}
