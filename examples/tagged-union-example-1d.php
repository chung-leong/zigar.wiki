<?php

$m = zigar_use(__DIR__ . '/tagged-union-example-1.zig');

foreach ([$m->a, $m->b, $m->c, $m->d] as $number) {
    foreach ($number as $tag => $value) {
        switch ($tag) {
            case $m->Number->__tag->integer:
                echo "This is not reachable\n";
                break;
            case 'integer':
                echo "Do something with integer\n";
                break;
            case 'big_integer':
                echo "Do something with big integer\n";
                break;
            case 'decimal':
                echo "Do something with decimal number\n";
                break;
            case 'complex': 
                echo "Do something with complex number\n";
                break;
        }
    }   
}

