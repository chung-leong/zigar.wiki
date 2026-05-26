<?php

$m = zigar_use(__DIR__ . '/optional-example-1.zig');

$text = 'Hello world';
debug_zval_dump($m->findIndex($text, 'w'));
debug_zval_dump($m->findIndex($text, 'z'));
