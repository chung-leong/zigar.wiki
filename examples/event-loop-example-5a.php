<?php

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() use($m) {
    $m = zigar_use(__DIR__ . '/event-loop-example-5.zig');
    $m->startup();
    $result1 = $m->spawn1(function() use($m) {
        $result2 = $m->spawn2();
        echo "result2 = $result2\n";
    });
    echo "result1 = $result1\n";
    $m->shutdown();
});
EventLoop::run();
