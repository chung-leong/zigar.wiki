<?php

$m = zigar_use(__DIR__ . '/abort-signal-example-3.zig');

$m->call(function($signal) {
    print_r($signal);
    echo "on() => ", $signal->on(), "\n";
    echo "off() => ", $signal->off(), "\n";
});
