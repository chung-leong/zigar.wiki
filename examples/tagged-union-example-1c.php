<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

foreach ($m->c as $tag => $value) {
    echo "$tag => $value\n";
}
