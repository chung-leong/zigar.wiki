<?php

$m = zigar_use(__DIR__ . '/generator-example-8.zig');

$m->call(function() {
    $avengers = [
        [
            'real_name' => 'Tony Stack',
            'superhero_name' => 'Ironman',
            'age' => 53,
        ],
        [
            'real_name' => 'Natasha Romanoff',
            'superhero_name' => 'Black Widow',
            'age' => 37,
        ],
    ];
    foreach ($avengers as $avenger) {
        yield $avenger;
    }
    throw new Exception('Dog ate soul stone');
});
