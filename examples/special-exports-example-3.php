<?php

$m = zigar_use(__DIR__ . '/special-exports-example-3.zig');
$zigar = $m->__zigar;

echo $zigar->typeOf($m->Error), "\n";
echo $zigar->typeOf($m->Struct), "\n";
echo $zigar->typeOf($m->StructEU), "\n";
echo $zigar->typeOf($m->StructO), "\n";
echo $zigar->typeOf($m->Union), "\n";
