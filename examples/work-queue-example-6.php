<?php

$m = zigar_use(__DIR__ . '/work-queue-example-6.zig');

try {
    $number = $m->getOneNumber();
    echo "One number: $number\n";
    echo "Multiple numbers:\n";
    foreach ($m->getMultipleNumbers() as $number) {
        echo "$number\n";
    }
} finally {
    $m->shutdown();
}