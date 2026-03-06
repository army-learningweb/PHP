<?php
get_header();
if (isset($_POST['btn-register'])) {
    global $error;
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $earn = $_POST['earn'];

    check_username($username);
    check_password($password);
    check_gender($gender);
    check_fullname($fullname);
    check_email($email);

    if(empty($error)){
        $new_user = [
            'fullname' => $fullname,
            'age' => $age,
            'email' => $email,
            'gender' => $gender,
            'username' => $username,
            'password' => $password,
            'earn' => $earn
        ];
        db_insert('tbl_users',$new_user);
        header('location: ?mod=user&controller=index');
    }
}
?>
<div id="content" class="bg-dark text-white">
    <div class="container pt-4" style="min-height: 600px;">
        <p class="p-0 m-0">
        <h3>Register</h3>
        </p>
        <a href="?mod=user&act=main" class="btn" style="background-color:#00A83F;"><i class="fa-solid fa-backward pe-4"></i>Member</a>
        <form action="#" method="post" class="w-25 mt-3">
            <?php check_error('fullname') ?>
            <input type="text" name="fullname" placeholder="Your fullname" class="form-control mb-2">
            <input type="number" name="age" placeholder="Your age" class="form-control mb-2">
            <?php check_error('email') ?>
            <input type="text" name="email" placeholder="@gmail.com" class="form-control mb-2">
            <?php check_error('gender') ?>
            <select name="gender" id="" class="form-select mb-2">
                <option value="">Choose your gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
            <?php check_error('username') ?>
            <input type="text" name="username" placeholder="Your username" class="form-control mb-2">
            <?php check_error('password') ?>
            <input type="text" name="password" placeholder="Your password" class="form-control mb-2">
            <input type="number" name="earn" placeholder="Your earn" class="form-control mb-2">
            <input type="submit" name="btn-register" value="Register" class="btn" style="background-color: #00A83F;">
        </form>
    </div>
</div>
<?php get_footer() ?>