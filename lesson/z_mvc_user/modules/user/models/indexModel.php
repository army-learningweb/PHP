<?php
function get_users($start,$page,$num_info_page){
    $users = db_fetch_array("SELECT * FROM `tbl_users` LIMIT $start,$num_info_page");
    return $users;
}