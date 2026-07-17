<?php

$m = zigar_use(__DIR__ . '/iterator-example-3.zig');

foreach ($m->range(3, 8) as $value) {
    echo "$value\n";
}
