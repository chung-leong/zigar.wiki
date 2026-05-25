<?php

$m = zigar_use(__DIR__ . '/tuple-example-1.zig');

for ($i = 0; $i < count($m->tuple); $i++) {
    echo $m->tuple[$i], "\n";
}
foreach ($m->tuple as $element) {
    echo $element, "\n";
}
print_r((array) $m->tuple);
print_r($m->tuple->__plain);
