<?php

$m = zigar_import(__DIR__ . '/import-example-1.zig', function ($name, $type) {
    if ($type === 'class') return null;
    return $name;
});

$obj = new Point(x: 1, y: 0);
