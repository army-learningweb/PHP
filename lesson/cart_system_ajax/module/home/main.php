<?php
get_header();
$phone = get_prod_by_cat_id(1);
$tablet = get_prod_by_cat_id(2);
$phone_title = get_name_cat_id(1);
$tablet_title = get_name_cat_id(2);
?>
<div id="main-content-wp" class="home-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar() ?>
        <div id="content" class="fl-right">
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $phone_title['name'] ?></h3>
                </div>
                <div class="section-detail">
                    <ul class="list-item clearfix">
                        <?php foreach ($phone as $item) { ?>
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
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $tablet_title['name'] ?></h3>
                </div>
                <div class="section-detail">
                    <ul class="list-item clearfix">
                       <?php foreach ($tablet as $item) { ?>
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
        </div>
    </div>
</div>
<?php get_footer() ?>