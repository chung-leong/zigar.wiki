<?php

$m = zigar_use(__DIR__ . '/file-example-5.zig');

$strm = fopen("php://memory", "w+");
fwrite($strm, "Hello world\n");
rewind($strm);
$m->print($strm);
// this call will fail
fclose($strm);
