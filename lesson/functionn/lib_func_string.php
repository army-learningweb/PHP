<?php

// Hàm về chuỗi
$str_name = 'lưu đức vỹ';

echo strlen($str_name)."<br>"; // Độ dài chuõi

echo ucfirst($str_name)."<br>"; // Viết hoa chữ cái đầu

echo trim($str_name)."<br>"; // Loại bỏ khoảng trắng

echo md5($str_name)."<br>"; // mã hóa

echo str_repeat($str_name,3)."<br>"; // lặp lại chuỗi

// Nối mảng thành chuỗi
$arr = ['a','b','c','d','e'];
echo join(',',$arr)."<br>";

// Nối chuỗi thành mảng
print_r( explode(' ',$str_name));





?>