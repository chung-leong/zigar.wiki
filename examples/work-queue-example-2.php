<?php

$m = zigar_use(__DIR__ . '/work-queue-example-2.zig');

$m->startup(4);
$m->print();
$m->shutdown();
