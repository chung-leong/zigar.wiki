<?php

$m = zigar_use(__DIR__ . '/bytes-example-1.zig');

$hello = new $m->Hello(number1: 1000, number2: 2000, number3: 12345);
$hello_copy = new $m->Hello(__bytes: $hello->__bytes);
print_r($hello);
print_r($hello_copy);
