<?php

$m = zigar_use(__DIR__ . '/pointer-example-1.zig');

$m->b->child->number1 = -123;
$m->b->ptr->number1 = 123;
$m->b->child->print();
$m->b->ptr->print();
$m->a->print();
