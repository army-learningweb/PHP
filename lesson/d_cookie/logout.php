<?php

// Set cookie
setcookie('admin', true, time() - 3600, '/');

header('location: index.php');
