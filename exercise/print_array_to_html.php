<?php
// Mảng quản lí các bài viết
$list_article = [
    1 => [
        'id' => 1,
        'title' => 'Báo hôm nay...',
        'desc' => 'lorem ipsum content',
        'content' => ' There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believableIf you are going toa passage of Lorem Ipsum you need to be sure there isnt anything embarrassing hidden in the middle of text All the Lorem Ipsum generators on the Internet tend to repeat predefined chunksnecessary making this the first true generator on the Internet It uses a dictionary of over Latin wordcombined with a handful of model sentence structures to generate Lorem Ipsum which looks reasonable The generated Lorem Ipsum is therefore always free from repetition injected humour or non-characteristic words etc'
    ],
    2 => [
        'id' => 2,
        'title' => 'Báo ngày mai...',
        'desc' => 'lorem ipsum content 2',
        'content' => ' There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believableIf you are going toa passage of Lorem Ipsum you need to be sure there isnt anything embarrassing hidden in the middle of text All the Lorem Ipsum generators on the Internet tend to repeat predefined chunksnecessary making this the first true generator on the Internet It uses a dictionary of over Latin wordcombined with a handful of model sentence structures to generate Lorem Ipsum which looks reasonable The generated Lorem Ipsum is therefore always free from repetition injected humour or non-characteristic words etc'
    ]
]

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php foreach($list_article as $item) { ?>
        <p><b><?php echo $item['title'] ?></b></p>
        <p><i><?php echo $item['desc'] ?></i></p>
        <p><?php echo $item['content'] ?></p>
    <?php } ?>
</body>

</html>