<?php

// Cập nhật thông tin
$id = $_GET['id'];
$sql = "SELECT * FROM `tbl_users` WHERE `user_id` = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['btn-update'])) {
    
    $email = $_POST['email'];
    $gender = $_POST['gender'];

    $update_sql = "UPDATE `tbl_users` SET `email` = '$email', `gender` = '$gender' WHERE `user_id` = '$id'";
    $result = mysqli_query($conn, $update_sql);
    redirect_to('user', 'main');
}

?>

<?php get_header() ?>
<div id="content">
    <h2>Cập nhật thông tin</h2>
    <br>
    <form action="" method="post">
        <input type="text" name="email" id="" placeholder="@gmail.com" value="<?php echo $row['email'] ?>">
        <select name="gender" id="">
            <option value="">-Chọn giới tính</option>
            <option value="male" <?php if ($row['gender'] == 'male') echo "selected='selected'" ?>>Nam</option>
            <option value="female" <?php if ($row['gender'] == 'female') echo "selected='selected'" ?>>Nữ</option>
        </select>
        <input type="submit" value="Cập nhật" name="btn-update">
    </form>
</div>
<?php get_footer() ?>