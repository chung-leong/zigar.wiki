<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/abort-signal-example-1.zig');
    try {
        $m->start();
        $signal = new AbortSignal();
        EventLoop::delay(0.2, function() use($signal) {
            $signal->abort();
        });
        $m->idle(signal: $signal);
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    } finally {
        $m->stop();
    }
});
EventLoop::run();
