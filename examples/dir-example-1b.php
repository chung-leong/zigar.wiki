<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-1.zig');

$strm = opendir(__DIR__);
$m->scan($strm);
closedir($strm);
