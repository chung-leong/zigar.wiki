<?php

$m = zigar_use(__DIR__ . '/work-queue-example-1.zig');

$m->startup(4);
$m->hello('Tony');
$m->world();
$m->shutdown();
