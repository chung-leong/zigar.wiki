<?php

$m = zigar_use(__DIR__ . '/allocator-example-1.zig');
$result = $m->dupe('Hello world');
echo "$result\n";
