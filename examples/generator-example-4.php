<?php

$m = zigar_use(__DIR__ . '/generator-example-4.zig');

try {
    $m->start();
    foreach ($m->splitSequence('hello||world||123||chicken', '||') as $s) {
        echo "$s\n";
    }
} finally {
    $m->stop();
}
