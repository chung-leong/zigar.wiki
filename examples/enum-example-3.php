<?php

$m = zigar_use(__DIR__ . '/enum-example-3.zig');

$owner = new $m->Owner(pet: 'kangaroo', car: 'Toyota', computer: 'Dell');
print_r($owner->__plain);
echo "size = " . strlen($owner->__bytes) . "\n";
