<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/generator-example-6.zig');
    $m->call(function($callback) {
        for ($i = 0; $i < 5; $i++) {
            $callback("string $i");
        }
        $callback(null);
    });
});
EventLoop::run();
