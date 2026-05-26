<?php

$m = zigar_use(__DIR__ . '/enum-example-1.zig');

echo gettype($m->Pet->dog), "\n";
$m->print($m->Pet->dog);
$m->print($m->Pet->cat);
