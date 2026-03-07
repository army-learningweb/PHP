<?php

use Dom\Mysql;

$conn = mysqli_connect("localhost", "root", "", "practice");
if (!$conn) {
    echo " Kết nối thất bại";
} else {
    echo " Kết nối thành công";
}
$_SESSION['cart']['buy'] =
    [
        'id' => 1,
        'product' => 'iPhone 17',
        'price' => '1777777',
    ];
echo "<pre>";
print_r($_SESSION['cart']['buy']);
echo "</pre>";

$arr_to_str = json_encode($_SESSION['cart']['buy']);
echo $arr_to_str;

// $sql = "INSERT INTO `tb_deital_bill` (`bill_code`,`user_id`,`details`) VALUES ('111###','1','$arr_to_str')";
// mysqli_query($conn,$sql);

$sql_get_bill = "SELECT * FROM `tb_deital_bill` WHERE `bill_id` = '2'";
$result = mysqli_query($conn, $sql_get_bill);
$new_arr = [];
$row = mysqli_fetch_assoc($result);
$new_arr[] = $row;

$prod = $new_arr[0]['details'];
$arr_prod = json_decode($prod,true);
echo "<pre>";
print_r($arr_prod);
echo "</pre>";
