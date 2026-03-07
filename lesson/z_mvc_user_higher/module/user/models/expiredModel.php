<?php
function expired_delete_user()
{
    $allow_time = 60 * 60; // thời gian cho phép
    $limit_time = time() - $allow_time; // Thời gian giới hạn
    db_delete("tb_users","`reg_date` < '$limit_time' AND `is_active` = '0'");
}


