<?php
function construct(){
       
}

function indexAction(){
    $page= $_GET['page'];
    load_model('index');
    $page = get_page_by_id($page);
    $data['page'] = $page;
    load_view('index',$data);
};