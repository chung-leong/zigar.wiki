<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/abort-signal-example-2.zig');
    $m->start();
    try {
        $signal = new AbortSignal;
        EventLoop::delay(0.2, function() use($signal) {
            $signal->abort();
        });
        $numbers = $m->pointless(signal: $signal);
        print_r($numbers);
    } finally {
        $m->stop();
    }
});
EventLoop::run();
