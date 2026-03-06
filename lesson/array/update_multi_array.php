<?php
// Cập nhật giá trị mảng đa chiều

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

$list_users_2[1]['fullname'] = 'LuuVy'; // Cập nhật lại giá trị mới cho fullname ở key 1

echo "<pre>";
print_r($list_users_2);
echo "</pre>";
