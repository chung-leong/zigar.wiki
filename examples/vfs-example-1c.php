<?php

require_once __DIR__ . '/VariableStream.php';

$m = zigar_use(__DIR__ . '/vfs-example-1.zig');

$foo = "";
$m->create("/var://foo", "Ralph Wiggum");
echo $foo;
