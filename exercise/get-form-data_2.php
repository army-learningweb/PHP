<?php
// láy dữ liệu form đăng nhập gồm: tên đăng nhập, mật khẩu
if (isset($_POST['btn-register'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $phone_number = $_POST['phone_number'];
    $gender = $_POST['gender'];

    function get_gender($gender)
    {
        $arr_gender = [' Nam ',' Nữ '];
        return $arr_gender[$gender];
    }


    echo "$fullname -- $username -- $password -- $phone_number --". get_gender($gender);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <h1>Register form</h1>
        <input type="text" name="fullname" id="" placeholder="fullname"><br><br>
        <input type="text" name="username" id="" placeholder="username"><br><br>
        <input type="password" name="password" id="" placeholder="password"><br><br>
        <input type="number" name="phone_number" id="" placeholder="phone"><br><br>
        <select name="gender" id="" value="">
            <option value="0">Nam</option>
            <option value="1">Nữ</option>
        </select>
        <br><br>
        <input type="submit" value="login" name="btn-register">
    </form>
</body>

</html>