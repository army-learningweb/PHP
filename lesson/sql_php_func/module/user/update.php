<?php
$id = $_GET['id'];
$user_info = db_fetch_row("SELECT * FROM `tbl_users` WHERE `user_id` = $id");
if (isset($_POST['btn-update'])) {

    $error = [];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    check_fullname($fullname);
    check_email($email);
    if (empty($error)) {
        db_update('tbl_users', "fullname = '$fullname'", "user_id = $id");
        db_update('tbl_users', "email = '$email'", "user_id = $id");
        redirect_to('user', 'main');
    }
};
?>

<?php get_header() ?>
<div id="content">
    <h2>Cập nhật thông tin</h2>
    <br><br>
    <form action="" method="post">
        <?php check_error('fullname') ?>
        <input type="text" name="fullname" id="" placeholder="<?php echo $user_info['fullname'] ?>">
        <?php check_error('email') ?>
        <input type="text" name="email" id="" placeholder="<?php echo $user_info['email'] ?>">
        <input type="submit" value="Cập nhật thông tin" name="btn-update">
    </form>
</div>
<?php get_footer() ?>