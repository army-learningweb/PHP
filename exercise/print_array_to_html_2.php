<?php
// Mảng quản lí các sản phẩm
$list_prod = [
    1 => [
        'id' => 1,
        'name' => 'iPhone 17 promax',
        'desc' => 'lorem ipsum content',
        'price' => '39.950.000d'
    ],
    2 => [
        'id' => 2,
        'name' => 'iPhone 15 promax',
        'desc' => 'lorem ipsum content',
        'price' => '29.950.000d'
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
    <?php foreach($list_prod as $item) { ?>
        <p><b><?php echo $item['name'] ?></b></p>
        <p><i><?php echo $item['desc'] ?></i></p>
        <p><?php echo $item['price'] ?></p>
    <?php } ?>
</body>

</html>