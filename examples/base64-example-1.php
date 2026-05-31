<?php

$m = zigar_use(__DIR__ . '/base64-example-1.zig');

$hello = new $m->Hello(number1: 1000, number2: 2000);
$url = "http://example.net/?s={$hello->__base64}";
$parts = parse_url($url);
parse_str($parts['query'], $variables);
$hello_copy = new $m->Hello(__base64: $variables['s']);
print_r($hello);
print_r($hello_copy);
