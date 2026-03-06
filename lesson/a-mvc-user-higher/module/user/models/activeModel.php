<?php
function update_is_active($token){
    return db_update("tb_users","`is_active` = '1'","`active_token` = '$token'");
}

function check_and_active($token){
    global $error;
    $error = [];

    $user = db_fetch_row("SELECT * FROM `tb_users` WHERE `active_token` = '$token'");
    
    if(empty($user['active_token'])){
        $error['token'] = "<h1 style='color: red'>Kích hoạt thất bại vui lòng thử lại !</h1>";
        return false;
    }

    if($user['is_active'] == 1 ){
        $error['token'] = "<h1 style='color: orange'>Tài khoản đã được kích hoạt trước đó =='</h1>";
        return false;
    }else{
        update_is_active($token);
        $error['token'] = "<h1 style='color: green'>Kích hoạt tài khoản thành công ^^</h1>";
        return true;
    }
}