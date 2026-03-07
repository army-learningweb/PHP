<?php

if (isset($_POST['btn-login'])) {

    $error = [];

    if (empty($_POST['username'])) {
        $error['username'] = 'Không để trống tên đăng nhập';
    } else {
        $username = $_POST['username'];
    }


    if (empty($_POST['gender'])) {
        $error['gender'] = 'Cần chọn giới tính';
    } else {
        $gender = $_POST['gender'];
    }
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
    <style>
        input[type] {
            display: block;
            margin-bottom: 8px;
        }

        p {
            color: red;
        }
    </style>
    <form action="" method="post">
        <h1>Check select</h1>
        <input type="text" name="username" value="<?php echo isset($username) ? $username : '' ?>" placeholder="username">

        <!-- Giữ lại giá trị khi form nhập sai -->
        <p><?php echo !empty($error['username']) ? $error['username'] : ''; ?></p>
        
        <select name="gender" id="">
            <option value="">--chọn giới tính--</option>
            <option <?php if (!empty($gender) && $gender == 'male') echo "selected = 'selected' " ?>value="male">Nam</option>
            <option <?php if (!empty($gender) && $gender == 'female') echo "selected = 'selected' " ?>value="female">Nữ</option>
        </select>
        <p><?php echo !empty($error['gender']) ? $error['gender'] : ''; ?></p>
        <input type="submit" value="login" name="btn-login">
    </form>
</body>

</html>