<?php

function sum_multiple_number()
{
    $number = func_get_args(); // Lấy tham số hàm theo dạng mảng
    $t = 0;
    foreach ($number as $item) {
        $t += $item;
    }
    echo $t;
};


function create_input_html($type, $name, $option = [])
{

    $type = func_get_arg(0); // Lấy tham số theo từng tham số truyền vào
    $name = func_get_arg(1);
    $option = func_get_arg(2);

    if (is_array($option)) {
        $value = $option['value'];
        $id = $option['id'];
    };

    $input_html = "<input type = '$type' name = '$name' value = '$value' id = '$id' />";

    echo $input_html;
}

create_input_html('text', 'username', $option = ['value' => 'username' , 'id' => 'input_form']);
