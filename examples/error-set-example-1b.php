<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

debug_zval_dump($m->FileOpenError->OutOfMemory == $m->AllocationError->OutOfMemory);
debug_zval_dump($m->FileOpenError->OutOfMemory instanceof $m->FileOpenError);
debug_zval_dump($m->AllocationError->OutOfMemory instanceof $m->AllocationError);
