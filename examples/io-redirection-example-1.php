<?php

$m = zigar_use(__DIR__ . '/io-redirection-example-1.zig');
$zigar = $m->__zigar;

switch (PHP_OS_FAMILY) {
  case 'Windows': $ext = 'dll'; break;
  case 'Darwin': $ext = 'dylib'; break;
  default: $ext = 'so'; break;
}

$path = __DIR__ . "/lib/print.${ext}";
ob_start();
$m->call($path, 'print');
$captured = ob_get_clean();
debug_zval_dump($captured);
