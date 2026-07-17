<?php

$m = zigar_use(__DIR__ . '/file-example-1.zig');

$strm = fopen("php://memory", "w+");
for ($i = 0; $i < 3; $i++) {
    fwrite($strm, "Hello world\n");
}
rewind($strm);
$m->print($strm);
fclose($strm);
