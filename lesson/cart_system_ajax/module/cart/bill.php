<?php
if(isset($_POST['checkout'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $tel = $_POST['tel'];
    $note = $_POST['note'];
}
?>

<?php get_header() ?>
<div id="main-content-wp" class="checkout-page ">
    <div class="wp-inner clearfix">
        <?php get_sidebar() ?>
        <div id="content" class="fl-right">
            <div class="section" id="checkout-wp">
                <div class="section-head">
                    <h3 class="section-title">Xác nhận đơn hàng</h3>
                </div>
                <div class="section-detail">
                    <h3 class="section-title">Thông tin cá nhân</h3>
                    <table class="table">
                        <tr>
                            <td>Họ tên</td>
                            <td>Email</td>
                            <td>Địa chỉ</td>
                            <td>Tel</td>
                            <td>Ghi chú</td>
                        </tr>
                        <tr>
                            <td><?php echo $fullname ?></td>
                            <td><?php echo $email ?></td>
                            <td><?php echo $address ?></td>
                            <td><?php echo $tel ?></td>
                            <td><?php echo $note ?></td>
                        </tr>
                    </table>
                    <h3 class="section-title">Sản phẩm</h3>
                    <table class="table">
                        <tr>
                            <td>Ảnh</td>
                            <td>Tên</td>
                            <td>Giá</td>
                            <td>Số lượng</td>
                            <td>Thành tiền</td>
                        </tr>
                        <?php foreach($_SESSION['cart']['prod'] as $item) { ?>
                        <tr>
                            <td><img src="<?php echo $item['img'] ?>" width="50px"></td>
                            <td><?php echo $item['name'] ?></td>
                            <td><?php echo currency_format($item['price']) ?></td>
                            <td><?php echo $item['quantity']?></td>
                            <td><?php echo currency_format($item['sub_price'])?></td>
                        </tr>
                        <?php } ?>
                        <tr>
                            <td><b>Tổng tiền: <?php echo currency_format(get_total_price()) ?></b></td>
                        </tr>
                    </table>
                    <a href="?mod=cart&act=thank" style="margin-top:10px;display:inline-block; border:1px solid gainsboro; padding:5px 20px;">Xác nhận</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer() ?>