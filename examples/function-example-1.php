<?php

$m = zigar_use(__DIR__ . '/function-example-1.zig');

$result = $m->toUpperCase('Hello world');
echo "$result\n";
