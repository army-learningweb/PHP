<?php get_header() ?>
<div id="main-content-wp" class="home-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar() ?>
        <div id="content" class="fl-right">
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $mobile_name['name'] ?></h3>
                </div>
                <div class="section-detail">
                    <ul class="list-item clearfix">
                        <?php foreach($mobile as $item) { ?>
                        <li>
                            <a href="product/details/chi-tiet-san-pham-<?php echo $item['id'] ?>.html" title="" class="thumb">
                                <img src="<?php echo $item['img'] ?>" alt="">
                            </a>
                            <a href="product/details/chi-tiet-san-pham-<?php echo $item['id'] ?>.html" title="" class="title"><?php echo $item['name'] ?></a>
                            <p class="price"><?php echo currency_format($item['price']) ?></p>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $tablet_name['name'] ?></h3>
                </div>
                <div class="section-detail">
                   <ul class="list-item clearfix">
                        <?php foreach($tablet as $item) { ?>
                        <li>
                            <a href="product/details/chi-tiet-san-pham-<?php echo $item['id'] ?>.html" title="" class="thumb">
                                <img src="<?php echo $item['img'] ?>" alt="">
                            </a>
                            <a href="product/details/chi-tiet-san-pham-<?php echo $item['id'] ?>.html" title="" class="title"><?php echo $item['name'] ?></a>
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