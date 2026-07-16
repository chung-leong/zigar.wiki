<?php

$m = zigar_use(__DIR__ . '/php-fn-example-2.zig');

function hello($number, $text) {
    echo "number = $number, text = $text\n";
}
$callback = new $m->Callback('hello');
$m->setCallback($callback);
$m->runCallback();
$m->setCallback(null);
