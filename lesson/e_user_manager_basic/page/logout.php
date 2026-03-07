<?php

setcookie('user_login',$username,time()-3600,'/');
redirect_to('login');

?>