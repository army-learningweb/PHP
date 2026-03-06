<?php
// Dùng chung cho các action bên dưới
function construct()
{
    load_model('index');
};

// Index --------------------------------
function indexAction()
{   
    load('helper','format');
    load('helper','pagging');

    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $num_info_page = 5;
    $start = ($page - 1)* $num_info_page;
    $users = get_users($start,$page,$num_info_page);

    $data['users'] = $users;
    $data['page'] = $page;
    $data['start'] = $start;
    $data['num_info_page'] = $num_info_page;
    
    load_view('index',$data);
}

// Add user --------------------------------
function addAction(){
    $error = [];
    $data['error'] = $error;
    load_view('add',$data);
}

// Remove ---------------------------------
function removeAction(){
    $id = $_GET['id'];
    db_delete('tbl_users',"user_id = $id");
    header('location: ?mod=user&controller=index');
}

// Update ---------------------------------
function updateAction(){
    $error = [];
    $id = $_GET['id'];
    $data['id'] = $id;
    $data['error'] = $error;
    load_view('update',$data);
}
