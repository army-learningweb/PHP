<?php

// Xóa thành viên
$id = $_GET['id'];
$sql = "DELETE FROM `tbl_users` WHERE user_id = $id ";
$result = mysqli_query($conn,$sql);
redirect_to('user','main');