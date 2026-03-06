<?php

$list_users = [
    1 => [
        'id' => 1,
        'fullname' => 'LuuDucVy'
    ],
    2 => [
        'id' => 2,
        'fullname' => 'TranBaoChau'
    ]
];

// Thêm phần tử vào mảng đa chiều
$list_users[3] = [
    'id' => 3,
    'fullname' => 'KhanhTran'
];

//================================
$list_users[4]['id'] = 4;
$list_users[4]['username'] = 'NamPhong';

echo "<pre>";
print_r($list_users);
echo "</pre>";
