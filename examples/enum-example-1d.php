<?php

$m = zigar_use(__DIR__ . '/enum-example-1.zig');

debug_zval_dump($m->Pet->cat->__string);
debug_zval_dump($m->Pet->cat->__plain);
