<?php 

$m = zigar_use(__DIR__ . '/int-example-4.zig');

$pref = new $m->UserPreferences(
    option2: 2,
    option3: 7,
    option4: 15,
    option7: 1,
    option8: 3,
);

print_r($pref);
echo "size = " . strlen($pref->__bytes) . "\n";
