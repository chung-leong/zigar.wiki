<?php

$m = zigar_use(__DIR__ . '/pointer-example-1.zig');

debug_zval_dump($m->b->child->number1, $m->b->child->number2);
debug_zval_dump($m->b->ptr->number1, $m->b->ptr->number2);
