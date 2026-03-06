<?php
// Khởi tạo mảng đa chiều

// Mảng đa chiều với key mặc định
$list_users = [20+
    [
        'id' => 1,
        'fullname' => 'LuuDucVy'
    ],
    [
        'id' => 2,
        'fullname' => 'TranBaoChau'
    ]
];

// Mảng đa chiều với key xác định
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

echo "<pre>";
print_r($list_users_2);
echo "</pre>";
