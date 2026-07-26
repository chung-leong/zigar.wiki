<?php

$m = zigar_use(__DIR__ . '/multithread-example-1.zig');

$m->startup();
try {
    $m->call(function() {
        echo "Callback invoked\n";
    });
    sleep(1);
} finally {
    $m->shutdown();
}
