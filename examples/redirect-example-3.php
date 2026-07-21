<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/redirect-example-3.zig');

$root = new VirtualDir([
    'sub' => new VirtualDir([
        'aardvark.txt' => new VirtualFile(<<<AARDVARK
            _.---._    /\\
            ./'       "--`\//
        ./              o \
        /./\  )______   \__ \
        ./  / /\ \   | \ \  \ \
        / /  \ \  | |\ \  \7
            "     "    "  "        VK

        AARDVARK),
    ]),
]);
VirtualFSStream::add_root_node('hello', $root);
$dir = opendir("vfs://hello");
$m->__zigar->redirect('root', function($path) use($dir) {
    if (str_starts_with($path, '/remote/')) {
        $query = rawurlencode(substr($path, 8));
        return "https://echo.free.beeceptor.com?q=$query"; 
    }
    return $dir;
});
$m->print("/sub/aardvark.txt");
$m->print("/remote/something");
