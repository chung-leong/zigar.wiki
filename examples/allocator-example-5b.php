<?php

$m = zigar_use(__DIR__ . '/allocator-example-5.zig');

$m->call(function($allocator) use($m) {
    return new $m->Avenger([
        'real_name' => 'Tony Stark',
        'superhero_name' => 'Ironman',
        'age' => 53,
    ], allocator: $allocator);
});
