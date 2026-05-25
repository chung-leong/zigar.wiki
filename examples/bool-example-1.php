<?php

$m = zigar_use(__DIR__ . '/bool-example-1.zig');

debug_zval_dump($m->not(true));
debug_zval_dump($m->not(false));
