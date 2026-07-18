<?php

$m = zigar_use(__DIR__ . '/allocator-js-example-2.zig');

$buf1 = $m->allocator->dupe('Hello world');
$m->allocator->free($buf1);
$buf2 = $m->allocator->dupe(new ArrayBuffer(128));
$m->allocator->free($buf2);
$array = $m->allocator->dupe(new Int32Array([ 1, 2, 3, 4 ]));
$m->allocator->free($array);
