<?php

$m = zigar_use(__DIR__ . '/promise-example-5.zig');

$m->call(function ($callback) {
    $callback('Hello world');
});
$m->call(function ($callback) {
    $callback(new Exception('someone farted in your general direction'));
});
