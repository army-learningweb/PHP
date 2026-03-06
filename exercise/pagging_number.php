<?php

// Tính số trang $num_page hiển thị
// khi có tổng số bài $total_rows và số bài trên mỗi trang $num_per_page

$total_rows = 13; // Tổng số bài viết
$num_per_page = 3; // Số bài biết muốn hiển thị
$num_page = ceil($total_rows / $num_per_page); // Tính số trang
echo $num_page;





?>