<?php
get_header();

// Lấy dnah sách thành viên
$sql = "SELECT * FROM `tbl_users`";
$result = mysqli_query($conn, $sql);

// Đếm số tổng
$total_info = mysqli_num_rows($result);

// Đưa dữ liệu vào mảng users
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

foreach($users as &$user){
    $user['url_remove'] = "?mod=user&act=remove&id={$user['user_id']}";
    $user['url_update'] = "?mod=user&act=update&id={$user['user_id']}";
}
?>
<div id="content">
    <a href="?mod=user&act=add">Thêm mới</a>
    <h2>Danh sách thành viên</h2>
    <em>Hiện có <b><?php echo $total_info ?> thành viên</b></em>
    <?php if(!empty($users)) { ?>
        <table border="1">
        <thead>
            <tr">
                <td>STT</td>
                <td>userID</td>
                <td>username</td>
                <td>fullname</td>
                <td>email</td>
                <td>gender</td>
                <td>password</td>
                <td colspan="2">config</td>
            </tr>
        </thead>
        <tbody>
            <?php
            $temp = 1;
            foreach ($users as $item) {
            ?>
                <tr>
                    <td><?php echo $temp++ ?></td>
                    <td><?php echo $item['user_id'] ?></td>
                    <td><?php echo $item['username'] ?></td>
                    <td><?php echo $item['fullname'] ?></td>
                    <td><?php echo $item['email'] ?></td>
                    <td><?php echo $item['gender'] ?></td>
                    <td><?php echo $item['password'] ?></td>
                    <td><a href="<?php echo $item['url_update'] ?>">Sửa</a></td>
                    <td><a href="<?php echo $item['url_remove'] ?>">Xóa</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php }else{
        echo "<p>Không có dữ liệu</p>";
    } ?>
</div>
<?php get_footer() ?>