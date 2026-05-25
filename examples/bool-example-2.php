<?php

$m = zigar_use(__DIR__ . '/bool-example-2.zig');

$pref = new $m->UserPreferences(option8: true);
print_r($pref);
echo "size = " . strlen($pref->__bytes) . "\n";
