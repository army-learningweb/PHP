<?php

// Tạo biến lưu trữ danh sách thành viên
$list_users = [
    1 => [
        'name' => 'LuuDucVy',
        'age' => 27,
        'weight' => '59kg'
    ],
    2 => [
        'name' => 'TranBaoChau',
        'age' => 20,
        'weight' => '50kg'
    ],
];

echo "<pre>";
print_r($list_users);
echo "</pre>";

// tạo biến lưu trữ danh sách sản phẩm
$list_prods = [
    1 => [
        'name' => 'iPhone 17',
        'price' => '29.999.999d'
    ],
    2 => [
        'name' => 'Latop ACER',
        'price' => '29.999.999d'
    ],
];

echo "<pre>";
print_r($list_prods);
echo "</pre>";

// hiển thị thông tin cá nhân ( các thông tin được lưu dưới dạng biến)
$fullname = "luu duc vy";
$age = 27;
$weight = 59;

echo "Tôi tên là $fullname tôi năm nay $age tuổi và có cân nặng $weight kg";
?>