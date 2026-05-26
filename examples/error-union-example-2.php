<?php

$m = zigar_use(__DIR__ . '/error-union-example-2.zig');

$numbers = [ 1, 2, 3, -4, 5 ];
try {
    $sqrts = $m->getSquareRoots($numbers);
    foreach ($sqrts as $index => $sqrt) {
        $number = $numbers[$index];
        echo "sqrt($number) = $sqrt\n";
    }
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
