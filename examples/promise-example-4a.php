<?php

require_once(__DIR__ . '/vendor/autoload.php');

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/promise-example-4.zig');
    $m->startup(4);
    try {
        $f = $m->calcFactorial(500);
        echo "$f\n";
    } finally {
        $m->shutdown();
    }
});
EventLoop::run();
