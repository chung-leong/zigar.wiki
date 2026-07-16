<?php

$m = zigar_use(__DIR__ . '/generator-example-9.zig');

$m->call(function() {
    $catchphrases = [
        'Eat my shorts!',
        'Don\'t have a cow, man!',
        '¡Ay, caramba!',
    ];
    foreach ($catchphrases as $catchphrase) {
        yield $catchphrase;
    }
});
