<?php

$m = zigar_import(__DIR__ . '/import-example-1.zig', function ($name, $type) {
    return ($type === 'function') ? '¯\_(ツ)_/¯' : $name;
});

'¯\_(ツ)_/¯'();
