<?php

$m = zigar_use(__DIR__ . '/struct-example-2.zig');

$user = new $m->User(
    id: 1234,
    name: "Bigus Dickus",
    email: "madeupname12@rome.gov.it",
    age: 32,
    address: null,
);
$user->address = [
    'street' => '1 Colosseum Sq.',
    'city' => 'Rome',
    'state' => 'NY',
    'zipCode' => '10001',
];
$user->print();
