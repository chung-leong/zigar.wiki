<?php

$m = zigar_use(__DIR__ . '/file-example-6.zig');

$strm = fopen("php://memory", "w+");
for ($i = 0; $i < 3; $i++) {
    fwrite($strm, "Hello world\n");
}
rewind($strm);
$m->print($strm);
rewind($strm);
$m->printAgain();
// this prints nothing since the file offset is at the end
$m->printAgain();
$strm = null;
// the file descriptor is not valid at this point
try {
    $m->printAgain();
} catch (Exception $e) {
    echo "$e\n";
}
