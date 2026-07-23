<?php

$m = zigar_use(__DIR__ . '/import-example-1.zig');
$m->__zigar->import(function ($name, $type) {
    return ($type === 'function') ? '¯\_(ツ)_/¯' : $name;
});

'¯\_(ツ)_/¯'();
