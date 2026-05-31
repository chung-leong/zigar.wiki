<?php

$m = zigar_use(__DIR__ . '/redirect-example-2.zig');

$strm = fopen('php://filter/write=string.toupper/resource=php://output', "w+");
$m->__zigar->redirect('stderr', $strm);
$m->hello();

$strm = fopen('php://filter/write=string.rot13/resource=php://output', "w+");
$m->__zigar->redirect('stderr', $strm);
$m->hello();
