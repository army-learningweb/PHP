<?php

// thêm phần tử vào mảng (đơn) với key mặc định
$list_numbers = [1, 2, 3, 4, 5];
$list_numbers[] = 6;
echo "<pre>";
print_r($list_numbers);
echo "</pre>";

// thêm phần tử vào mảng (đơn) với key xác định;
$list_numbers_second = [
    1 => 1,
    2 => 2,
    3 => 3,
    4 => 4,
    5 => 5,
];
$list_numbers_second[6] = 6;
echo "<pre>";
print_r($list_numbers_second);
echo "</pre>";