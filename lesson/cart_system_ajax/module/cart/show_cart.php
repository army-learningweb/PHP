<?php
get_header();
$prods = isset($_SESSION['cart']['prod']) ? $_SESSION['cart']['prod'] : "";

?>
<div id="main-content-wp" class="cart-page">
    <div class="section" id="breadcrumb-wp">
        <div class="wp-inner">
            <div class="section-detail">
                <h3 class="title">Giỏ hàng</h3>
            </div>
        </div>
    </div>
    <div id="wrapper" class="wp-inner clearfix">
        <?php if (!empty($_SESSION['cart']['prod'])) { ?>
            <form action="?mod=cart&act=update" method="post">
                <div class="section" id="info-cart-wp">
                    <div class="section-detail table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td>Mã sản phẩm</td>
                                    <td>Ảnh sản phẩm</td>
                                    <td>Tên sản phẩm</td>
                                    <td>Giá sản phẩm</td>
                                    <td>Số lượng</td>
                                    <td colspan="2">Thành tiền</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prods as $item) { ?>
                                    <tr>
                                        <td><?php echo $item['code'] ?></td>
                                        <td>
                                            <a href="<?php echo $item['url_detail'] ?>" title="" class="thumb">
                                                <img src="<?php echo $item['img'] ?>" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="<?php echo $item['url_detail'] ?>" title="" class="name-product"><?php echo $item['name'] ?></a>
                                        </td>
                                        <td class="price"><?php echo currency_format($item['price']) ?></td>
                                        <td>
                                            <input type="number" name="qty[<?php echo $item['id'] ?>]" value="<?php echo ($item['quantity']) ?>" class="num-order" data-id="<?php echo $item['id']?>" min="1" max="10">
                                        </td>
                                        <td class="sub_price-<?php echo $item['id'] ?>"><?php echo currency_format($item['sub_price']) ?></td>
                                        <td>
                                            <a href="<?php echo $item['url_remove'] ?>" title="" class="del-product"><i class="fa fa-trash-o"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="7">
                                        <div class="clearfix">
                                            <p id="total-price" class="fl-right">Tổng giá: <span><?php echo currency_format(get_total_price()) ?></span></p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7">
                                        <div class="clearfix">
                                            <div class="fl-right">  
                                                <a href="?mod=cart&act=checkout" title="" id="checkout-cart">Thanh toán</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="section" id="action-cart-wp">
                    <div class="section-detail">
                        <p class="title">Click vào <span>“Cập nhật giỏ hàng”</span> để cập nhật số lượng. Nhập vào số lượng <span>0</span> để xóa sản phẩm khỏi giỏ hàng. Nhấn vào thanh toán để hoàn tất mua hàng.</p>
                        <a href="?" title="" id="buy-more">Mua tiếp</a><br />
                        <a href="?mod=cart&act=remove_all" title="" id="delete-cart">Xóa giỏ hàng</a>
                    </div>
                </div>
            </form>
        <?php
        } else {
            echo "<p style='text-align:center;'> Giỏ hàng hiện đang trống ! </p>";
        }
        ?>
    </div>
</div>
<?php
get_footer();
?>