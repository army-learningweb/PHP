<?php

// Hàm về mảng

// Kiểm tra key có tồn tại trong mảng
$list_number = [1, 2, 3, 4, 5];
$list_number_2 = 'aaaaa';
$list_number_3 = [6, 7, 8, 9, 10];
if (array_key_exists(1, $list_number)) {
    echo "Chỉ số key có trong mảng <br>";
} else {
    echo "Không có chỉ số key muốn tìm <br>";
};

// Kiểm tra giá trị có tồn tại trong mảng
if (in_array(1, $list_number)) {
    echo " Giá trị có trong mảng <br> ";
} else {
    echo " Gía trị không có trong mảng <br>";
};

// Kiểm tra có phải mảng không
if (is_array($list_number_2)) {
    echo " Đây là mảng <br>";
} else {
    echo " Đây không phải là mảng <br>";
}

// Đếm tổng số phần tử có trong mảng
echo count($list_number) . "<br>";

// Nối mảng
$new_array = array_merge($list_number, $list_number_3);
print_r($new_array);
