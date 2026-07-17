<?php

$m = zigar_use(__DIR__ . '/promise-example-5.zig');

$m->call(function () {
    return 'Hello world';
});
$m->call(function () {
    throw new Exception('dingo ate my baby');
});
