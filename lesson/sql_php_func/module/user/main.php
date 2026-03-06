<?php
get_header();
$users = db_fetch_array("SELECT * FROM `tbl_users`");
$total_users = count($users);
foreach ($users as &$item) {
    $item['url_remove'] = "?mod=user&act=remove&id={$item['user_id']}";
    $item['url_update'] = "?mod=user&act=update&id={$item['user_id']}";
}
?>

<div id="content">
    <a href="?mod=user&act=add">Thêm thành viên</a>
    <br><br>
    <em>Có <b>(<?php echo $total_users ?>)</b> thành viên</em>
    <br>
    <br>
    <?php if (!empty($users)) { ?>
        <table border=1>
            <tr>
                <td>ID</td>
                <td>Username</td>
                <td>Fullname</td>
                <td>Email</td>
                <td>Gender</td>
                <td colspan="2">Config</td>
            </tr>
            <?php foreach ($users as $user) { ?>
                <tr>
                    <td><?php echo $user['user_id'] ?></td>
                    <td><?php echo $user['username'] ?></td>
                    <td><?php echo $user['fullname'] ?></td>
                    <td><?php echo $user['email'] ?></td>
                    <td><?php echo $user['gender'] ?></td>
                    <td><a href="?mod=user&act=update&id=<?php echo $user['url_update'] ?>">Sửa</a></td>
                    <td><a href="?mod=user&act=remove&id=<?php echo $user['url_remove'] ?>">Xóa</a></td>

                </tr>
            <?php } ?>
        </table>
    <?php } else {
        echo "<p>Chưa có dữ liệu </p>";
    } ?>
</div>

<?php get_footer() ?>