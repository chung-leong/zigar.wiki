<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

debug_zval_dump($m->v->integer);
$m->v = [ 'integer' => 1234 ];
debug_zval_dump($m->v->integer);
