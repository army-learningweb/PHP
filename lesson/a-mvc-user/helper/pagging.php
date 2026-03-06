<?php
function get_pagging($page,$num_info_page){
    $total_row = db_num_rows("SELECT * FROM `tbl_users`");
    $num_page = ceil($total_row/$num_info_page);
    $str_pagging = "<ul class='pagination'>";
    if($page > 1){
        $btn_prev = $page - 1;
        $str_pagging.= "<li class='page-item'><a class='page-link bg-dark text-white' href='?mod=user&controller=index&page=$btn_prev'>Prev</a></li>";
    };
    for($i = 1; $i <= $num_page; $i++){
        if($i == $page){
            $str_pagging.="<li class='page-item active'><a class='page-link bg-dark text-white' href='?mod=user&controller=index&page=$i'>$i</a></li>";
        }else{
            $str_pagging.="<li class='page-item'><a class='page-link bg-dark text-white' href='?mod=user&controller=index&page=$i'>$i</a></li>";
        }
    };
    if($page < $num_page){
        $btn_next = $page + 1;
        $str_pagging.= "<li class='page-item'><a class='page-link bg-dark text-white' href='?mod=user&controller=index&page=$btn_next'>Next</a></li>";
    };
    $str_pagging.="</ul>";
    return $str_pagging;
}