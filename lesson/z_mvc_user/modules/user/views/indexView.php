<?php
get_header();
?>
<div id="content" class="bg-dark text-white">
    <div class="container pt-4" style="min-height: 600px;">
        <h3>Out list user</h3><span><a href="?mod=user&controller=index&action=add" class="btn d-inline-block mt-3" style="background-color:#00A83F">Become member</a></span>
        <table class="table w-50 table-dark mt-3">
            <thead>
                <tr>
                    <td>STT</td>
                    <td>Tên</td>
                    <td>Email</td>
                    <td>Tuổi</td>
                    <td>Thu nhập</td>
                    <td colspan="2">Config</td>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)) {
                    $temp = $start+1;
                    foreach ($users as $user) { ?>
                        <tr>
                            <td><?php echo $temp++ ?></td>
                            <td><?php echo $user['fullname'] ?></td>
                            <td><?php echo $user['email'] ?></td>
                            <td><?php echo $user['age'] ?></td>
                            <td><?php echo currency_format($user['earn']) ?></td>
                            <td><a href="?mod=user&controller=index&action=update&id=<?php echo $user['user_id'] ?>">Sửa</a></td>
                            <td><a href="?mod=user&controller=index&action=remove&id=<?php echo $user['user_id'] ?> ">Xóa</a></td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
        <?php echo get_pagging($page,$num_info_page) ?>
    </div>
</div>
<?php
get_footer();
?>