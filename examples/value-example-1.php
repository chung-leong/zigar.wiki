<?php

$m = zigar_use(__DIR__ . '/value-example-1.zig');

$hello = new $m->Hello(number1: 1000, number2: 2000);
print_r($hello);
$hello->__value = [ 'number3' => 3000 ];
print_r($hello);
