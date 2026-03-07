<?php
function construct(){
    load_model('index');
}
function indexAction(){
    $id = isset($_GET['id'])? $_GET['id'] : '';
    $prod = get_prod_by_id($id);
    if($prod){ add_to_cart($prod);}
    update_cart();
    $prods = isset($_SESSION['cart']['buy']) ? $_SESSION['cart']['buy'] : '';
    $data['prods'] = $prods;
    load_view('index',$data);
};

function removeAction(){
    load_model('remove');
}

function remove_allAction(){
    load_model('removeAll');
}

function updateAction(){
    load_model('update');
}

function checkoutAction(){
    $prods = isset($_SESSION['cart']['buy']) ? $_SESSION['cart']['buy'] : '';
    $data['prods'] = $prods;
    load_view('checkout',$data);
}

function thankAction(){
    if(!empty($_SESSION['cart'])){
        unset($_SESSION['cart']);
        update_cart();
    }
    load_view('thank');
}