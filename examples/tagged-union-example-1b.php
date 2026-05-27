<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

debug_zval_dump($m->b->big_integer);
debug_zval_dump($m->b->integer);
