<?php

$m = zigar_use(__DIR__ . '/type-example-2.zig');

print_r(new $m->Int32(1234));
print_r(new $m->Point(x: 0.5, y: 0.7));
foreach ($m->PizzaTopping as $item) {
    echo "$item\n";
}
// foreach ($m->FatalError as $error) {
//     echo "$error\n";
// }
