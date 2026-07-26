<?php



$m = zigar_use(__DIR__ . '/multithread-example-2.zig');

$m->startup();
try {
    $m->call(function() {
        echo "Callback invoked\n";
    });
} finally {
    $m->shutdown();
}
