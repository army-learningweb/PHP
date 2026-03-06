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

function render_menu($data,$menu_id ="main-menu",$menu_class="" ,$parent_id = 0, $level = 0)
{   
    if($level == 0)
        $result = "<ul id='$menu_id'>";
    else
        $result = "<ul class='sub-menu'>";
    foreach ($data as $item) {
        if ($item['parent_id'] == $parent_id) {
            $result .= "<li><a href=''>{$item['name']}</a>";
            if (has_child($data,$item['id'])) {
                $result .= render_menu($data,$menu_id,$menu_class, $item['id'], $level + 1);
            }
            $result .= "</li>";
        }
    }
    $result .= "</ul>";
    return $result;
}

echo render_menu($clothes_shop,"footer-menu","text-dark",0,0);
?>