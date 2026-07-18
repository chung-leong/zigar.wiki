<?php

$m = zigar_use(__DIR__ . '/generator-example-3.zig');

$m->start();
try {
    foreach ($m->getStrings() as $s);
} catch (Exception $e) {
    echo "$e\n";
} finally {
    $m->stop();
}
