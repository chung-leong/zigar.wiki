<?php

$m = zigar_use(__DIR__ . '/float-example-1.zig');

debug_zval_dump($m->getPi80() === $m->getPi64()); 
debug_zval_dump($m->getPi128() === $m->getPi64());

echo (float) M_PI, "\n";
echo (double) M_PI, "\n";