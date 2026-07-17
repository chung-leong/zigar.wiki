<?php

require_once(__DIR__ . '/vendor/autoload.php');

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/promise-example-4.zig');
    try {
        $m->calcFactorial(500, callback: function($f) {
            $fragment = substr($f, 0, 40);
            echo "callback received: $fragment...\n";
        });
    } finally {
        $m->shutdown();
    }
});
EventLoop::run();
