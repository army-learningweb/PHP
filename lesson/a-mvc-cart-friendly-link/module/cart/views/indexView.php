<?php get_header() ?>
<div id="main-content-wp" class="cart-page">
    <div class="section" id="breadcrumb-wp">
        <div class="wp-inner">
            <div class="section-detail">
                <h3 class="title">Giỏ hàng</h3>
            </div>
        </div>
    </div>
    <div id="wrapper" class="wp-inner clearfix">
        <div class="section" id="info-cart-wp">
            <div class="section-detail table-responsive">
                <?php if(!empty($_SESSION['cart']['buy'])) { ?>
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
                                <a href="" title="" class="thumb">
                                    <img src="<?php echo $item['img'] ?>" alt="">
                                </a>
                            </td>
                            <td>
                                <a href="" title="" class="name-product"><?php echo $item['name'] ?></a>
                            </td>
                            <td class="price"><?php echo currency_format($item['price']) ?></td>
                            <td>
                                <input type="number" name="num-order" value="<?php echo $item['quantity'] ?>" class="num-order" data-id="<?php echo $item['id']?>" min="1" max="10">
                            </td>
                            <td class="sub-price-<?php echo $item['id'] ?>"><?php echo currency_format($item['sub_price']) ?></td>
                            <td>
                                <a href="?mod=cart&controller=index&action=remove&id=<?php echo $item['id'] ?>" title="" class="del-product"><i class="fa fa-trash-o"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7">
                                <div class="clearfix">
                                    <p id="total-price" class="fl-right">Tổng giá: <span><?php get_total_price() ?></span></p>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="7">
                                <div class="clearfix">
                                    <div class="fl-right">
                                        <a href="check/kiem-tra-don-hang.html" title="" id="checkout-cart">Thanh toán</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <?php }else{
                    echo "<p> Giỏ hàng trống </p>";
                } ?>
            </div>
        </div>
        <div class="section" id="action-cart-wp">
            <div class="section-detail">
                <p class="title">Click vào <span>“Cập nhật giỏ hàng”</span> để cập nhật số lượng. Nhập vào số lượng <span>0</span> để xóa sản phẩm khỏi giỏ hàng. Nhấn vào thanh toán để hoàn tất mua hàng.</p>
                <a href="home/trang-chu.html" title="" id="buy-more">Mua tiếp</a><br/>
                <a href="?mod=cart&controller=index&action=remove_all" title="" id="delete-cart">Xóa giỏ hàng</a>
            </div>
        </div>
    </div>
</div>
<?php get_footer() ?>