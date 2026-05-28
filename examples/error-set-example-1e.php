<?php 

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

debug_zval_dump((string) $m->FileOpenError->AccessDenied);
debug_zval_dump((string) $m->FileOpenError->OutOfMemory);
debug_zval_dump((string) $m->FileOpenError->FileNotFound);
debug_zval_dump((string) $m->AllocationError->OutOfMemory);
