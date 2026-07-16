<?php

$m = zigar_use(__DIR__ . '/generator-example-1.zig');

try {
    $m->start();
    foreach ($m->getStrings() as $s) {
        echo "$s\n";
    }
} finally {
    $m->stop();
}
