<?php

$m = zigar_use(__DIR__ . '/generator-example-6.zig');

$m->call(function() {
    for ($i = 0; $i < 5; $i++) {
        yield "string $i";
    }
});
