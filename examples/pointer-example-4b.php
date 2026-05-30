<?php

$m = zigar_use(__DIR__ . '/pointer-example-4.zig');

$a = 1234;
$m->set(new $m->I32($a), 5678);
debug_zval_dump($a);
