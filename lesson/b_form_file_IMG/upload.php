<?php

if(isset($_POST['btn-save'])){
    echo "<pre>";
    // Test $_FILES
    print_r($_FILES['file']);
    echo "<pre>";

    // Tạo đường dẫn UPLOAD
    $temporary_path = "upload/";
    $upload_path = $temporary_path.($_FILES['file']['name']);
    
    // Chuyển file vào thư mục Upload
    if(move_uploaded_file($_FILES['file']['tmp_name'],$upload_path)){
        echo " Thêm thành công";
        header('location: index.php');
    }else{
        echo " Thêm thất bại";
    }
}



?>