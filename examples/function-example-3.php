<?php

$m = zigar_use(__DIR__ . '/function-example-3.zig');

$rect = new $m->Rectangle(left: 5, right: 10, width: 20, height: 10);
echo $rect->size(), "\n";
echo $m->Rectangle->size(left: 5, right: 10, width: 30, height: 15), "\n";
