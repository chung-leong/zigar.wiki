<?php

$m = zigar_use(__DIR__ . '/php-fn-example-2.zig');

$global = "some value";

$m->setCallback(function($number, $text) use($global) {
    echo "number = $number, text = $text, global = $global\n";
});
$m->runCallback();
$m->setCallback(null);
