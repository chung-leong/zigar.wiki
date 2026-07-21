<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/vfs-example-1/module.zig');

$root = new VirtualDir([
    'output' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('hello', $root);
$dir = opendir("vfs://hello");
$fd = $m->__zigar->redirect('root', $dir);
$m->save("/output/ralph.txt", "Ralph Wiggum");
$data = file_get_contents("vfs://hello/output/ralph.txt");
debug_zval_dump($data);
