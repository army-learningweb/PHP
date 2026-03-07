<?php
get_header();
$cat_id = $_GET['cat_id'];
$prods_by_cat = get_prod_by_cat_id($cat_id);
$prods_cat_name = get_name_cat_id($cat_id);
?>
<div id="main-content-wp" class="category-product-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar() ?>
        <div id="content" class="fl-right">
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $prods_cat_name['name'] ?></h3>
                    <p class="section-desc">Có <?php echo total_count($prods_by_cat) ?> sản phẩm trong mục này</p>
                </div>
                <div class="section-detail">
                    <ul class="list-item clearfix">
                        <?php foreach($prods_by_cat as $item) { ?>
                        <li>
                            <a href="<?php echo $item['url_details'] ?>" title="" class="thumb">
                                <img src="<?php echo $item['img'] ?>" alt="">
                            </a>
                            <a href="<?php echo $item['url_details'] ?>" title="" class="title"><?php echo $item['name'] ?></a>
                            <p class="price"><?php echo currency_format($item['price']) ?></p>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <div class="section" id="pagenavi-wp">
                <div class="section-detail">
                    <ul id="list-pagenavi">
                        <li class="active">
                            <a href="" title="">1</a>
                        </li>
                        <li>
                            <a href="" title="">2</a>
                        </li>
                        <li>
                            <a href="" title="">3</a>
                        </li>
                    </ul>
                    <a href="" title="" class="next-page"><i class="fa fa-angle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
get_footer();
?>