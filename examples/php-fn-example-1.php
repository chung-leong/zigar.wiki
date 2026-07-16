<?php 

$m = zigar_use(__DIR__ . '/php-fn-example-1.zig');

function hello($number, $text) {
    echo "number = $number, text = $text\n";
};
$callback = new $m->Callback('hello');
print_r($callback);
