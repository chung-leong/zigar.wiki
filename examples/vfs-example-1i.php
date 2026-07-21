<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/vfs-example-1/module.zig');

$root = new VirtualDir([
    'output' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('hello', $root);
$dir = opendir("vfs://hello");
$m->__zigar->redirect('root', function($path) use($dir) {
    echo "path = $path\n";
    if (str_starts_with($path, '/tmp/')) return; 
    return $dir;
});
$m->save("/output/ralph.txt", "Ralph Wiggum");
$data = file_get_contents("vfs://hello/output/ralph.txt");
debug_zval_dump($data);
// saving to real file
$m->save("/tmp/lisa.txt", "Lisa Simpson");
$data = file_get_contents("/tmp/lisa.txt");
debug_zval_dump($data);
