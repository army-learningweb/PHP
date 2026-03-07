<?php

// Kết nối cơ sở dữ liệu
$conn = mysqli_connect('localhost','root','','unitop');
if(!$conn) echo "Kết nối không thành công";