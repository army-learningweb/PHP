<?php

$user = [
    'id' => 1,
    'username' => 'luuvy158'
];

$user['username'] = 'luuvy159'; 

unset($user['id']); // Xóa phần tử mảng (đơn)

echo "<pre>";
print_r($user);
echo "</pre>";