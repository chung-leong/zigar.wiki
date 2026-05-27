<?php

$m = zigar_use(__DIR__ . '/bare-union-example-1.zig');

foreach ($m->b as $tag => $value) {
    echo "$tag => ";
    print_r($value);
    echo "\n";
}
print_r($m->b->__plain);
