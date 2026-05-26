<?php

$m = zigar_use(__DIR__ . '/enum-example-2.zig');

echo "donut? " . (($m->junk == $m->JunkFood->donut) ? 'yes' : 'no') . "\n";
$m->junk = $m->JunkFood->taco; 
echo "taco? " . (($m->junk == $m->JunkFood->taco) ? 'yes' : 'no') . "\n";
$m->print();
$m->junk = 101;
echo "mystery food #100? " . (($m->junk == $m->JunkFood(100)) ? 'yes' : 'no') . "\n";
echo "mystery food #101? " . (($m->junk == $m->JunkFood(101)) ? 'yes' : 'no') . "\n";
$m->print();
