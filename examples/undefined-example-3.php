<?php

$m = zigar_use(__DIR__ . '/undefined-example-3.zig');

$struct = new $m->NumberAndUnknown(number: 1234);
print_r($struct);
