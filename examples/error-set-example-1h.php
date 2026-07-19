<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

$obj = json_decode('{"error":"file not found"}');
$e = $m->FileOpenError($obj);
echo "$e\n";
