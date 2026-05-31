<?php

$m = zigar_use(__DIR__ . '/data-type-example-3.zig');

$raw_data = new Uint8Array(800 * 600 * 4);
$pixels = $m->U8Pixels($raw_data);
print_r($pixels);
$pixel_slice = $pixels->{'*'};
print_r($pixel_slice);
$pixel_slice[3] = [ 255, 255, 255, 255 ];
print_r($pixel_slice);
