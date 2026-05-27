<?php

$m = zigar_use(__DIR__ . '/extern-struct-example-1.zig');

echo "Extern:\n";
$a = unpack("sint16/a6padding/Qint64", $m->ext_struct->__bytes);
echo "{$a['int16']}\n";
echo "{$a['int64']}\n";
echo "Regular (wrong):\n";
$b = unpack("sint16/a6padding/Qint64", $m->reg_struct->__bytes);
echo "{$b['int16']}\n";
echo "{$b['int64']}\n";
