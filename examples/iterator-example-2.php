<?php

$m = zigar_use(__DIR__ . '/iterator-example-2.zig');

foreach ($m->range(3, 8) as $name => $value) {
    echo "$name => $value\n";
}
