<?php

$m = zigar_use(__DIR__ . '/pointer-example-8.zig');

echo "Before: ";
print_r($m->ptr->{'*'});
$m->ptr->__length = 5;
echo "After: ";
print_r($m->ptr->{'*'});
$m->ptr->__length = 10;
echo "Restored: ";
print_r($m->ptr->{'*'});
