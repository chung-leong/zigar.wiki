<?php

$m = zigar_use(__DIR__ . '/promise-example-6.zig');

$m->call(function() { 
    throw new Exception('out of memory'); 
});
$m->call(function() { 
    throw new Exception('my hovercraft is full of eels');
});
