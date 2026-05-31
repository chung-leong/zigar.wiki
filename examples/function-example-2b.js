<?php

$m = zigar_use(__DIR__ . '/function-example-2.zig');

$rect = new $m->Rectangle(left: 5, right: 10, width: 30, height: 15);
echo $rect->size(), "\n";
