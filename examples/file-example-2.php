<?php

$m = zigar_use(__DIR__ . '/file-example-2.zig');

$m->print('hello');
// redirecting stderr to memory stream
$strm = fopen("php://memory", "w+");
$m->__zigar->redirect('stderr', $strm);
$m->print('world');
// rewind stream and read its contents
rewind($strm);
$content = stream_get_contents($strm);
echo "Captured: $content";
