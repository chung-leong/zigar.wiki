<?php

$m = zigar_use(__DIR__ . '/generator-example-2.zig');

try {
    $m->start();
    foreach ($m->getStrings() as $s) {
        echo "$s\n";
        break;
    }
} finally {
    echo "finally\n";
    $m->stop();
}
