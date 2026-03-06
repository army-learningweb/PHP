<?php

$number = [1,2,3,4,5];


foreach($number as $key => $value){
    echo "$key - $value <br>";
};

$list_users = [
    1 => [
        'id' => 1,
        'username' => 'luuvy'
    ],
    2 => [
        'id' => 2,
        'username' => 'anhkhang'
    ]
    ];

foreach($list_users as $key => $value){
    echo "<pre>";
    print_r ($value);
    echo "</pre>";
};