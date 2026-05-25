<?php

$m = zigar_use(__DIR__ . '/int-example-1.zig');

debug_zval_dump($m->getInt32(1234));
debug_zval_dump($m->getInt33(1234));
debug_zval_dump($m->getInt256(1234));
