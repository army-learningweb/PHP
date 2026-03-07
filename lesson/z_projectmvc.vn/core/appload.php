<?php
defined('APPPATH') OR exit('Không được quyền truy cập phần này');

// Require file config/database
require CONFIGPATH . DIRECTORY_SEPARATOR . 'database.php';

// Require file config/config
require CONFIGPATH . DIRECTORY_SEPARATOR . 'config.php';

// Require file config/email
require CONFIGPATH . DIRECTORY_SEPARATOR . 'email.php';

// Require file config/autoload
require CONFIGPATH . DIRECTORY_SEPARATOR . 'autoload.php';

// Require core database
require LIBPATH . DIRECTORY_SEPARATOR . 'database.php';

// Require core base

require COREPATH . DIRECTORY_SEPARATOR . 'base.php';

if (is_array($autoload)) {
    foreach ($autoload as $type => $list_auto) {
        if (!empty($list_auto)) {
            foreach ($list_auto as $name) {
                load($type, $name);
            }
        }
    }
}

//connect db
db_connect($db);

require COREPATH . DIRECTORY_SEPARATOR . 'router.php';
















