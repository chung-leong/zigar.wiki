<?php

$m = zigar_use(__DIR__ . '/allocator-example-3.zig');

$m->call(function() {
    return 'Hello world';
});
