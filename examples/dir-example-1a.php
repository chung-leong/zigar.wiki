<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-1.zig');

$dir = new VirtualDir([
    'harry-truman.txt' => new VirtualFile,
    'doris-day.txt' => new VirtualFile,
    'red-china.txt' => new VirtualFile,
    'johnnie-ray.txt' => new VirtualFile,
    'south-pacific.txt' => new VirtualFile,
    'walter-winchell.txt' => new VirtualFile,
    'joe-dimaggio.txt' => new VirtualFile,
    'wiki' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('we-didnt-start-the-fire', $dir);
$strm = opendir('vfs://we-didnt-start-the-fire');
$m->scan($strm);
closedir($strm);
