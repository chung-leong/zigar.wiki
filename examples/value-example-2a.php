<?php

$m = zigar_use(__DIR__ . '/value-example-2.zig');

$number = new $m->I32(1234);
print_r($number);
print_r($number->__value);
