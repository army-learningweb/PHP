<?php

$a = 3;
// if đơn
if($a % 2 == 0) echo "$a là số chẵn";

// if else
if($a % 2 == 0){
    echo "$a là số chẵn";
}else{
    echo "$a là số lẻ";
}

// if elseif
if($a % 2 == 0){
    echo "$a là số chẵn";
}elseif($a % 2 != 0){
    echo "$a là số lẻ";
}else{
    echo "nope";
}



?>