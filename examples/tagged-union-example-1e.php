<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

debug_zval_dump($m->Number->__tag($m->a) === $m->Number->__tag->integer);
echo "{$m->Number->__tag($m->a)}\n";
