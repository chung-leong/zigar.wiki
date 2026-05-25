<?php

$m = zigar_use(__DIR__ . '/void-example-3.zig');

$tale = $m->Idiot->tell();
print_r($tale);
echo strlen($tale->__bytes), "\n";
