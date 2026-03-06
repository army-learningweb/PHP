<?php

// Hiển thị mảng theo danh mục đa cấp
$str = "-";

$list_category = [
    'Giáo dục' => ['Khuyến học', 'Du học'],
    'Thể thao' => ['Châu Âu' , 'Châu Á']
];

foreach($list_category as $key => $value){
    echo "<pre>";
    print_r($key."<br>".str_repeat($str,2).$value[0]."<br>".str_repeat($str,2).$value[1]);
    echo "</pre>";
}






?>