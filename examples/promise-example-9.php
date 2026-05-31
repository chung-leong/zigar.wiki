<?php

$m = zigar_use(__DIR__ . '/promise-example-9.zig');

$result1 = $m->get1();
echo "$result1\n";
try {
    $m->get2();
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
