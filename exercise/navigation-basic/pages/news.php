<div id="content">
    <ul id="thumps">
        <?php foreach($news as $item) { ?>
        <li>
            <a href="#">
                <img src="<?php echo $item['img'] ?>" alt="">
                <b><?php echo $item['title'] ?></b>
                <i><?php echo $item['date'] ?></i>
            </a>
        </li>
        <?php } ?>
    </ul>
</div>