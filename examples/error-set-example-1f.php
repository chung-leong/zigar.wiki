<?php

$m = zigar_use(__DIR__ . '/error-set-example-1.zig');

debug_zval_dump($m->FileOpenError(16));
debug_zval_dump($m->FileOpenError('access denied'));
debug_zval_dump($m->FileOpenError('AccessDenied'));
debug_zval_dump($m->FileOpenError(32));
