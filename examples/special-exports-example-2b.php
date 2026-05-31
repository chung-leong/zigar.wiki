<?php

$m = zigar_use(__DIR__ . '/special-exports-example-2.zig');
$zigar = $m->__zigar;

echo $zigar->alignOf($m->Struct1), "\n";
echo $zigar->alignOf($m->Struct2), "\n";
