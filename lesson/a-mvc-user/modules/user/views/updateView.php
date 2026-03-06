<?php
get_header();
$user_info = db_fetch_row("SELECT * FROM `tbl_users` WHERE user_id = $id");
if (isset($_POST['btn-update'])) {
    global $error;
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    check_fullname($fullname);
    check_email($email);

    if (empty($error)) {
        db_update('tbl_users',"fullname= '$fullname'","user_id = $id");
        db_update('tbl_users',"email= '$email'","user_id = $id");
        header('location: ?mod=user&controller=index');
    }
}
?>
<div id="content" class="bg-dark text-white">
    <div class="container pt-4" style="min-height: 600px;">
        <p class="p-0 m-0">
        <h3>Update Info</h3>
        </p>
        <a href="?mod=user&act=main" class="btn" style="background-color:#00A83F;"><i class="fa-solid fa-backward pe-4"></i>Member</a>
        <form action="#" method="post" class="w-25 mt-3">
            <?php check_error('fullname') ?>
            <input type="text" name="fullname" placeholder="<?php echo $user_info['fullname'] ?>" class="form-control mb-2">
            <?php check_error('email') ?>
            <input type="text" name="email" placeholder="<?php echo $user_info['email'] ?>" class="form-control mb-2">
            <input type="submit" name="btn-update" value="Update" class="btn" style="background-color: #00A83F;">
        </form>
    </div>
</div>
<?php get_footer() ?>