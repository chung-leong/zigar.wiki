<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/thread-example-1.zig');
    $m->startup();
    try {
        $m->spawn(function() {
            echo "Hello world\n";
        });
        // wait two seconds
        $suspension = EventLoop::getSuspension();
        EventLoop::delay(2, function() use($suspension) {
            $suspension->resume();
        });
        $suspension->suspend();
    } finally {
        $m->shutdown();
    }   
});
EventLoop::run();
