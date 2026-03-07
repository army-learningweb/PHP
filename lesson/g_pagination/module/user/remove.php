<?php
$id = $_GET['id'];
db_delete('tbl_users', "user_id = $id");
redirect_to('user', 'main');
