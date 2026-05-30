<?php

$m = zigar_use(__DIR__ . '/meta-type-plain-example-3.zig');

$m->call(function ($arg) {
    print_r($arg);
});
