<?php
function construct(){
       
}

function indexAction(){
    $id = $_GET['id'];
    load_model('index');
    $prod = get_prod_by_cat_id($id);
    $cat_name = get_prod_cat_name($id);
    $data['prod'] = $prod;
    $data['cat_name'] = $cat_name;
    load_view('index',$data);
};

function detailsAction(){
    $id = $_GET['id'];
    load_model('details');
    $prod_detail = get_prod_detail_by_id($id);
    $data['prod_detail'] = $prod_detail;
    load_view('details',$data);
}