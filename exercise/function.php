<?php

// Xây dựng hàm kiểm tra số chẵn
// -- in ra dòng
// -- in ra true hoặc false


function check_even($random_number){
    if($random_number % 2 == 0){
        // echo "Đây là số chẵn";
        return true;
    }else{
        // echo "Đây là số lẻ";
        return false;
    }
};

$check = check_even(2) ? "true" : "false" ;

echo $check;