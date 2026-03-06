<?php
get_header();

// Phân trang
$page = isset($_GET['page']) ? $_GET['page'] : 1; // Lấy số trang
$num_info_page = 5; // Thông tin muốn hiện trên 1 trang
$start = ($page - 1) * $num_info_page; // Vị trí bắt đầu
$users = db_fetch_array("SELECT * FROM `tbl_users` LIMIT $start,$num_info_page");
$total_users = db_num_row("SELECT * FROM `tbl_users`");
$num_page = ceil($total_users / $num_info_page); // Tính số trang
foreach ($users as &$item) {
    $item['url_remove'] = "?mod=user&act=remove&id={$item['user_id']}";
    $item['url_update'] = "?mod=user&act=update&id={$item['user_id']}";
}

?>
<div id="content" class="bg-dark text-white">
    <div class="container pt-4" style="min-height: 600px;">
        <p class="p-0 m-0">
        <h3>Our Member List</h3> <span><i>Có <b>(<?php echo $total_users ?>)</b> Thành viên</i></span>
        </p>
        <a href="?mod=user&act=add" class="btn" style="background-color:#00A83F;"><i class="fa-solid fa-user pe-2"></i>Be come member</a>
        <?php if (!empty($users)) { ?>
            <table class="table table-responsive-md w-50 table-dark mt-3">
                <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Fullname</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th colspan="2">Config</th>
                </tr>
                <?php
                $temp = $start + 1  ;
                foreach ($users as $user) {
                ?>
                    <tr>
                        <td><?php echo $temp++ ?></td>
                        <td><?php echo $user['user_id'] ?></td>
                        <td><?php echo $user['fullname'] ?></td>
                        <td><?php echo $user['gender'] ?></td>
                        <td><?php echo $user['email'] ?></td>
                        <td><?php echo $user['username'] ?></td>
                        <td><a href="<?php echo $user['url_update'] ?>"><i class="fa-solid fa-user-pen"></i></a></td>
                        <td><a href="<?php echo $user['url_remove'] ?>"><i class="fa-solid fa-minus"></i></a></td>
                    </tr>
                <?php } ?>
            </table>
            <?php echo get_pagging($page,$num_page,"?mod=user&act=main&page")?>
        <?php } else {
            echo "<b> No data here </b>";
        } ?>
    </div>
</div>
<?php get_footer() ?>