<?php

if (isset($_POST['btn-save'])) {
    $file_name = pathinfo($_FILES['file']['name'], PATHINFO_FILENAME);
    $file_type = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $file_size = $_FILES['file']['size'];
    $temporary_path = $_FILES['file']['tmp_name'];
    $folder_path = 'upload/';
    $add_path = $folder_path . $file_name . "." . $file_type;

    $error = [];
    $file_type_allow = ['jpg', 'jpeg', 'png'];

    if (!in_array($file_type, $file_type_allow)) {
        $error['file_type'] = "Đuôi File không hợp lệ";
    } elseif ($file_size > 20 * 1024 * 1024) {
        $error['file_size'] = "File Không quá 20 MB";
    } else {
        if (file_exists($add_path)) {
            $k = 1;
            $new_add_path = $folder_path . $file_name . "-copy.". $file_type;
            $add_path = $new_add_path;
            $k = 1;
            while(file_exists($add_path)){
                $new_add_path = $folder_path . $file_name . "-copy($k).". $file_type;
                $k++;
                $add_path = $new_add_path;
            }
        }
    }

    if (empty($error)) {
        move_uploaded_file($temporary_path, $add_path);
    } else {
        echo "<pre>";
        print_r($error);
        echo "</pre>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Form Upload File</title>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        <h1>Form upload file</h1>
        <input type="file" name="file"><br><br>
        <input type="submit" name="btn-save" value="SaveFile">
    </form>
    <a href="remove.php">Xóa ảnh</a>
</body>

</html>