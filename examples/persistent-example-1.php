<?php 

$m = zigar_use(__DIR__ . '/persistent-example-1.zig', persistent: true);
$m->print();
$m = null;
gc_collect_cycles();

$n = zigar_use(__DIR__ . '/persistent-example-1.zig', persistent: true);
$n->print();
