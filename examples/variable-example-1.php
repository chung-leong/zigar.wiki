<?php

$m = zigar_use(__DIR__ . '/variable-example-1.zig');

echo "$m->numeric_constant\n";
$m->numeric_variable = 777;
$m->printNumericVariable();
