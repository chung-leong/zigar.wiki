<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/multithread-example-2.zig');
    $m->startup();
    EventLoop::onReadable(STDIN, function ($callbackId, $strm) use($m) {
        $cmd = trim(fgets($strm));
        if ($cmd === 'exit') {
            $m->shutdown();
            EventLoop::cancel($callbackId);
        }
    });
    $m->call(function() {
        echo "Callback invoked\n";
    });
});
EventLoop::run();
