<?php

$m = zigar_use(__DIR__ . '/error-union-example-1.zig');

try {   
    echo "sqrt(36) = " . $m->getSquareRoot(36) . "\n";
    echo "sqrt(-36) = " . $m->getSquareRoot(-36) . "\n";
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
