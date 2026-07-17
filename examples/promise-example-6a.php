<?php

$m = zigar_use(__DIR__ . '/promise-example-6.zig');

$m->call(function($allocator) {    
    return $allocator->dupe('Hello world');
});
$m->call(function() {    
    return 'Hello world';
});
