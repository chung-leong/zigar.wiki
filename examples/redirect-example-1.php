<?php

$m = zigar_use(__DIR__ . '/redirect-example-1.zig');

$strm = fopen('php://memory', "r+");
fwrite($strm, "1234, 4567, 3.1416\n");
rewind($strm);

$m->__zigar->redirect('stdin', $strm);
$result = $m->scan();
print_r($result);
