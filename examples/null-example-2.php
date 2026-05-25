<?php

$m = zigar_use(__DIR__ . '/null-example-2.zig');

$struct = new $m->NumberAndNothing(number: 1234);
print_r($struct);
