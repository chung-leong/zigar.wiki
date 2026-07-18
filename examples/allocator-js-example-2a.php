<?php

$m = zigar_use(__DIR__ . '/allocator-js-example-2.zig');

$buf = $m->allocator->alloc(4);
$m->allocator->free($buf);
$point = new $m->Point(x: 1, y: 2, allocator: $m->allocator);
$m->allocator->free($point);
