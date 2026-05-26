<?php

$m = zigar_use(__DIR__ . '/enum-example-1.zig');

debug_zval_dump((string) $m->Pet->cat);
debug_zval_dump((int) $m->Pet->cat);

