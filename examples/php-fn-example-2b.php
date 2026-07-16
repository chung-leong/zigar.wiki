<?php

$m = zigar_use(__DIR__ . '/php-fn-example-2.zig');

function hello($number, $text) {
    echo "number = $number, text = $text\n";
}
$m->setCallback('hello');
$m->runCallback();
$m->setCallback(null);
