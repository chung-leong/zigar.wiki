<?php

$m = zigar_use(__DIR__ . '/generator-example-7.zig');

$m->call(function() {
    try  {
        for ($i = 0; $i < 10; $i++) {
            echo "generating: ${i}\n";
            yield $i;
        }
    } finally {
        echo "finally\n";
    }
    echo "the end\n";
});
