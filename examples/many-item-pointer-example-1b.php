<?php

$m = zigar_use(__DIR__ . '/many-item-pointer-example-1.zig');

print_r($m->ptr);
$m->ptr->__length = 12;
print_r($m->ptr);
$m->ptr->__length = 10_000_000;
print_r($m->ptr);
