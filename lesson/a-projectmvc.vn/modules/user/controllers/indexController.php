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
    $users = get_users();
    $data['users'] = $users;
    load_view('index',$data);
}

// add -----------------------------------
function addAction()
{
    echo " Thêm dữ liệu ";
};

// edit ----------------------------------
function editAction()
{
    $id = (int) $_GET['id'];
    $item = get_user_by_id($id);
    show_array($item);
}
