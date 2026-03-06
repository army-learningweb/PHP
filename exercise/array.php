<?php

// Tạo mảng lưu các số lẻ từ 3 - > 150;

$list_odd_number = [];
for($i = 3; $i <= 150; $i++){
    if($i % 3 == 0){
        $list_odd_number[] = $i;
    }
};

echo "<pre>";
print_r($list_odd_number);
echo "</pre>"


?>