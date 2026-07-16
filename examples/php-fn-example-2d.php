<?php

$m = zigar_use(__DIR__ . '/php-fn-example-2.zig');

class Something {
    function __construct($arg) {
        $this->arg = $arg;
    }

    static function static_fn($number, $text) {
        echo "static: number = $number, text = $text\n";
    }

    function method($number, $text) {
        echo "instance: number = $number, text = $text, arg = $this->arg\n";
    }

    function __invoke($number, $text) {
        echo "magic: number = $number, text = $text, arg = $this->arg\n";
    }
}
$instance = new Something("foobar");

$m->setCallback([ 'Something', 'static_fn' ]);
$m->runCallback();

$m->setCallback([ $instance, 'method' ]);
$m->runCallback();

$m->setCallback($instance);
$m->runCallback();

$m->setCallback(null);
