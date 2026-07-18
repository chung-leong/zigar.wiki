<?php

$m = zigar_use(__DIR__ . '/allocator-js-example-1.zig');

$buf = $m->allocator->alloc(128, 256);
$m->allocator->free($buf);
