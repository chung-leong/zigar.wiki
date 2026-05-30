<?php

$m = zigar_use(__DIR__ . '/meta-type-string-example-3.zig');

$m->call(function ($arg) {
    echo "$arg\n";
});
