<?php

$number = [1, 2, 3, 4, 5];

$list_users = [
    1 => [
        'id' => 1,
        'username' => 'luuvy'
    ],
    2 => [
        'id' => 2,
        'username' => 'anhkhang'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php if (!empty($list_users)) { ?>
        <table border=1>
            <tr>
                <th>STT</th>
                <th>Username</th>
            </tr>
            <?php foreach ($list_users as $item) { ?>
                <tr>
                    <td><?php echo $item['id'] ?></td>
                    <td><?php echo $item['username'] ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else {
        echo "<p> Không tồn tại </p>";
    } ?>
</body>

</html>