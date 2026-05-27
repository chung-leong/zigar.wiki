<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

$c = $m->c;
echo $c->integer ?? $c->big_integer ?? $c->decimal, "\n";
