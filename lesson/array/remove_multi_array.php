<?php
// Khởi tạo mảng đa chiều

$list_users_2 = [
    1 => [
        'id' => 1,
        'fullname' => 'LuuDucVy'
    ],
    2 => [
        'id' => 2,
        'fullname' => 'TranBaoChau'
    ]
];

unset($list_users_2[2]); // xóa phần tử có key là 2
unset($list_users_2[1]['id']);
echo "<pre>";
print_r($list_users_2);
echo "</pre>";
