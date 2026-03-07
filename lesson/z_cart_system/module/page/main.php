<?php
get_header();
$id = $_GET['id'];
$page_info = get_page_by_id($id);
?>

<div id="main-content-wp" class="detail-news-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar() ?>
        <div id="content" class="fl-right">
            <div class="section" id="detail-news-wp">
                <div class="section-head">
                    <h3 class="section-title"><?php echo $page_info['name'] ?></h3>
                </div>
                <div class="section-detail">
                    <p class="create-date"><?php echo $page_info['date'] ?></p>
                    <div class="content-news">
                        <?php echo $page_info['content'] ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer()
?>