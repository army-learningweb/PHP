<?php
session_start();
// unset($_SESSION['articles']);
?>
<div id="content">
    <ul id="list-article">
        <?php if (isset($_SESSION['articles'])) { ?>
            <?php foreach ($_SESSION['articles'] as $item) { ?>
                <li>
                    <div class="avatar"><img src="<?php echo $item['avatar'] ?>" alt=""></div>
                    <div class="info-article">
                        <div class="title"> <?php echo $item['title'] ?></div>
                        <div class="desc"> <?php echo  $item['desc'] ?></div>
                        <div class="details"> <?php echo $item['content'] ?></div>
                    </div>
                </li>
            <?php } ?>
            <a href="?page=remove">Xóa tất cả bài viết</a>
        <?php } else {
            echo "<p> Chưa có bài viết nào </p>";
        } ?>
    </ul>
    
</div>