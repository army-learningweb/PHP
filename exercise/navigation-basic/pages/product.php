<div id="content">
    <ul id="thumps">
        <?php foreach($products as $item) { ?>
        <li>
            <a href="#">
                <img src="<?php echo $item['img'] ?>" alt="">
                <b><?php echo $item['name'] ?></b>
                <i><?php echo $item['price'] ?></i>
            </a>
        </li>
        <?php } ?>
    </ul>
</div>