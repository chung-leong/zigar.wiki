<?php

$m = zigar_use(__DIR__ . '/pointer-example-2.zig');

debug_zval_dump($m->int_ptr);
debug_zval_dump("{$m->int_ptr}");
debug_zval_dump($m->int_ptr == 123);
debug_zval_dump($m->int_ptr + 7);
debug_zval_dump($m->int_ptr - $m->int_ptr);
debug_zval_dump((double) $m->int_ptr);
