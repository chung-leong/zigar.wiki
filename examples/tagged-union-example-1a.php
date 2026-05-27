<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

debug_zval_dump($m->a->integer);
debug_zval_dump($m->b->big_integer);
debug_zval_dump($m->c->decimal);
debug_zval_dump($m->d->complex);
