<?php
get_header();
?>
<div id="content" class="bg-dark text-white">
    <div class="container pt-4" style="min-height: 600px;">
        <p class="p-0 m-0">
        <table class="table w-50 table-dark">
            <thead>
                <tr>
                    <td>STT</td>
                    <td>Tên</td>
                    <td>Email</td>
                    <td>Tuổi</td>
                    <td>Thu nhập</td>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)) {
                    $temp = 0;
                    foreach ($users as $user) { ?>
                        <tr>
                            <td><?php echo $temp++ ?></td>
                            <td><?php echo $user['fullname'] ?></td>
                            <td><?php echo $user['email'] ?></td>
                            <td><?php echo $user['age'] ?></td>
                            <td><?php echo currency_format($user['earn']) ?></td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
get_footer();
?>