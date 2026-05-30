<?php

$m = zigar_use(__DIR__ . '/anyopaque-pointer-example-2.zig');

$f = $m->fopen('anyopaque-pointer-example-2-out.txt', 'w');
$buffer = new $m->PtrVoid("Cześć! Jak się masz?\n");
$m->fwrite($buffer, count($buffer), 1, $f);
$m->fclose($f);
