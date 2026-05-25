<?php

$m = zigar_use(__DIR__ . '/void-example-2.zig');

print_r($m->array_of_nothing);
$m->array_of_nothing[3] = null;
try {
    $m->array_of_nothing[3] = 1;
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
