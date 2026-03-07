<?php
function construct(){
       
}

function indexAction(){
    load_model('index');
    $mobile = get_prod_by_cat_id(1);
    $tablet = get_prod_by_cat_id(2);
    $mobile_name = get_prod_cat_name(1);
    $tablet_name = get_prod_cat_name(2);
    $data = [
        'mobile' => $mobile,
        'tablet' => $tablet,
        'mobile_name' => $mobile_name,
        'tablet_name' => $tablet_name
    ];
    load_view('index',$data);
};