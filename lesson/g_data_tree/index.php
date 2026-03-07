<?php

function show_array($arr)
{
    echo "<pre>";
    print_r($arr);
    echo "</pre>";
}

$clothes_shop = [
    1 => [
        'id' => 1,
        'name' => 'Áo',
        'parent_id' => 0
    ],
    2 => [
        'id' => 2,
        'name' => 'Quần',
        'parent_id' => 0
    ],
    3 => [
        'id' => 3,
        'name' => 'Áo khoác',
        'parent_id' => 1
    ],
    4 => [
        'id' => 4,
        'name' => 'Quần jean',
        'parent_id' => 2
    ],
    5 => [
        'id' => 5,
        'name' => 'Áo sơ mi',
        'parent_id' => 1
    ],
    6 => [
        'id' => 6,
        'name' => 'Quần tây',
        'parent_id' => 2
    ],
    7 => [
        'id' => 7,
        'name' => 'Quần thun',
        'parent_id' => 2
    ]
];

function has_child($data, $id)
{
    // Tìm những mục có parent id = với id của danh mục
    foreach ($data as $item) {
        if ($item['parent_id'] == $id) return true;
    }
    return false;
}

function data_tree($data, $parent_id = 0, $level = 0)
{
    $result = [];
    foreach ($data as $item) {
        // Tìm những mục có parent id = 0
        if ($item['parent_id'] == $parent_id) {
            $item['level'] = $level;
            $result[] = $item;
            if (has_child($data, $item['id'])) {
                $result_child = data_tree($data, $item['id'], $level + 1);
                $result = array_merge($result, $result_child);
            }
        }
    }
    return $result;
}

$data = data_tree($clothes_shop, 0, 0);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table>
        <tr>
            <td>stt</td>
            <td>Danh mục</td>
        </tr>
        <?php
        $temp = 1;
        foreach ($data as $item) { ?>
            <tr>
                <td><?php echo $temp++ ?></td>
                <td><?php echo str_repeat("|--",$item['level']) .$item['name'] ?></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>