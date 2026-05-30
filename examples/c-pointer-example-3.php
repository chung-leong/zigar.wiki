<?php

$m = zigar_use(__DIR__ . '/c-pointer-example-3.zig');

$slice = new $m->CPtrU32(5);
print_r($slice);
