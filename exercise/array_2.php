<?php
// Xuất một mảng số nguyên chẵn từ một mảng số nguyên cho trước

$list_random_number = [1,2,3,4,5,6,7,8,9,10];

$list_even_number = [];

foreach($list_random_number as $number){
    if($number % 2 == 0){
        $list_even_number[] = $number;
    };
};

echo "<pre>";
print_r($list_even_number);
echo "</pre>";






?>