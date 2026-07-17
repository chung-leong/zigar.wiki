<?php

require_once(__DIR__ . '/vendor/autoload.php');

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/promise-example-3.zig');
    $m->start();
    try {
        echo "Waiting for result\n";
        $text = $m->getText();
        echo "$text\n";
    } finally {
        $m->stop();
    }
});
EventLoop::defer(function() {
    echo "Doing something else\n";
});
EventLoop::run();
