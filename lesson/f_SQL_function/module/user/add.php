<?php
get_header();

if (isset($_POST['btn-save'])) {

    $error = [];

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];

    check_fullname($fullname);
    check_username($username);
    check_password($password);
    check_email($email);
    check_gender($gender);

    if (empty($error)) {
        $data = [
        'username' => $username,
        'fullname' => $fullname,
        'email' => $email,
        'gender' => $gender,
        'password' => $password
    ];
    db_insert(`tbl_users`,$data);
    redirect_to('user','main');
    }
};

?>
<div id="content">
    <h2>Thêm thành viên</h2>
    <form action="" method="post">
        <?php check_error('fullname') ?>
        <input type="text" name="fullname" id="" placeholder="fullname">
        <?php check_error('email') ?>
        <input type="text" name="email" id="" placeholder="@gmail.com">
        <?php check_error('gender') ?>
        <select name="gender" id="">
            <option value="">-Chọn giới tính</option>
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
        </select>
        <?php check_error('username') ?>
        <input type="text" name="username" id="" placeholder="username">
        <?php check_error('password') ?>
        <input type="password" name="password" id="" placeholder="password">
        <input type="submit" value="Thêm thành viên" name="btn-save">
    </form>
</div>
<?php get_footer() ?>