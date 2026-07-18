<?php

$m = zigar_use(__DIR__ . '/allocator-example-4.zig');

$m->call(function() {
    return [
        'real_name' => 'Tony Stark',
        'superhero_name' => 'Ironman',
        'age' => 53,
    ];
});
