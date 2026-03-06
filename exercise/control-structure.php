<?php
// Tính tổng các số chẵn ( 2 + 4 + 6 + ...)
// $n = 9;
$total = 0;
// for ($i = 1; $i <= $n; $i++) {
//     if ($i % 2 == 0) {
//         $total += $i;
//     }
// }


// Tính tổng các số (1/3 + 1/6 + 1/9 + ...)
// for ($i = 3; $i <= $n; $i++) {
//     if ($i % 3 == 0) {
//         $total += (1/$i); 
//     }
// }


// Tính tổng chuỗi (1/2 + 2/3 + 3/4 +....n/n+1)
for ($i = 1; $i < 3; $i++) {
    $total += ($i / ($i + 1));
};
echo $total;
