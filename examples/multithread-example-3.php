<?php

$m = zigar_use(__DIR__ . '/multithread-example-3.zig');

$m->startup(4);
try {
    echo $m->getBeer(), "\n";
    echo "More beers:\n";
    foreach($m->getBeers() as $beer) {
        echo "$beer\n";
    }
} finally {
    $m->shutdown();
}
