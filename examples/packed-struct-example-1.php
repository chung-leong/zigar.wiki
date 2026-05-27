<?php

$m = zigar_use(__DIR__ . '/packed-struct-example-1.zig');

print_r($m->pac_struct);
print_r($m->reg_struct);
echo strlen($m->pac_struct->__bytes), "\n";
echo strlen($m->reg_struct->__bytes), "\n";
