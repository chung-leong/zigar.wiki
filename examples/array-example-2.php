<?php

$m = zigar_use(__DIR__ . '/array-example-2.zig');

$array = $m->get4(80);
echo $array[3], "\n";
foreach ($array as $value) {
    echo $value, "\n";
}
print_r($array);
