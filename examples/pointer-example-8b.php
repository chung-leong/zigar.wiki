<?php

$m = zigar_use(__DIR__ . '/pointer-example-8.zig');

$before = $m->ptr->{'*'};
$m->ptr->__length = 5;
$after = $m->ptr->{'*'};
$m->ptr->__length = 10;
$restored = $m->ptr->{'*'};

echo "before === after: " . ($before === $after ? 'true' : 'false') . "\n";
echo "before === restored: " . ($before === $restored ? 'true' : 'false') . "\n";
