<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

debug_zval_dump((int) $m->FileOpenError->AccessDenied);
debug_zval_dump((int) $m->FileOpenError->OutOfMemory);
debug_zval_dump((int) $m->FileOpenError->FileNotFound);
debug_zval_dump((int) $m->AllocationError->OutOfMemory);
