<?php

$m = zigar_use(__DIR__ . '/system-object-env-example-1.zig');

$m->__zigar->set('env', [
    'HOME' => '/home/fake',
    'USER' => 'fake',
]);
$m->print();
