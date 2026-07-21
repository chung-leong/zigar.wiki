<?php

$m = zigar_use(__DIR__ . '/vfs-example-1/module.zig');

$strm = fopen("php://memory", "w+");
$fd = $m->__zigar->redirect('stdout', $strm);
$m->save("/php://stdout", "Ralph Wiggum");
$data = stream_get_contents($strm, null, 0);
debug_zval_dump($data);
