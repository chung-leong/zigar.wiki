<?php

$m = zigar_use(__DIR__ . '/use-example-1.zig');

$point = new $m->Point(x: 123, y: 456);
print_r($point);
$m->hello();
echo $m->pi, "\n";
