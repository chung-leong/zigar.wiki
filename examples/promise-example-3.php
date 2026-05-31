<?php

$m = zigar_use(__DIR__ . '/promise-example-3.zig');

try {
    $m->start();
    $text = $m->getText();
    echo "$text\n";
} finally {
    $m->stop();
}
