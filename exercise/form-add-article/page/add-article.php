<?php
session_start();
if (isset($_POST['btn-save'])) {
    // Phất cờ
    $error = [];

    // Xử lí file ảnh , lấy file ảnh
    $file_name = pathinfo($_FILES['file']['name'], PATHINFO_FILENAME);
    $file_type = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $file_temporary = $_FILES['file']['tmp_name'];
    $folder_path = "public/images/";
    $file_path = $folder_path . $file_name . "." . $file_type;
    $file_type_allow = ['jpg','jpeg','png'];

    // Lấy giá trị
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $details = $_POST['details'];

    // Chuẩn hóa dữ liệu ( hạ cờ )
    if($_FILES['file']['error'] === UPLOAD_ERR_NO_FILE){
        $error['file'] = '*File rỗng';
    }else{
        if(!in_array($file_type,$file_type_allow)){
            $error['file'] = '*File không hợp lệ';
        }else{
            if(file_exists($file_path)){
                $new_file_path = $folder_path.$file_name."-copy.".$file_type;
                $file_path = $new_file_path;
                $k = 1;
                while(file_exists($file_path)){
                    $new_file_path = $folder_path.$file_name."-copy($k).".$file_type;
                    $k++;
                    $file_path = $new_file_path;
                }
            }
        }
    }

    check_title($title);
    check_desc($desc);
    check_details($details);

    // Kết luận
    if (empty($error)) {

        // Upload ảnh vào file
        move_uploaded_file($file_temporary,$file_path);

        // Session chứa thông tin bài viết
        $_SESSION['articles'][] =
            [
                'avatar' => $file_path,
                'title' => $title,
                'desc' => $desc,
                'content' => $details
            ];     
    }
}
?>

<div id="content">
    <h1>Add article</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="avatar">Ảnh đại diện</label>
        <input type="file" name="file" id="avatar"> <br>
        <?php check_error('file') ?>
        <input type="text" name="title" id="" placeholder="Tiêu đề bài viết" value="<?php echo show_value('title') ?>">
        <?php check_error('title') ?>
        <input type="text" name="desc" id="" placeholder="Mô tả" value = "<?php echo show_value('desc') ?>">
        <?php check_error('desc') ?>
        <textarea name="details" class="ckeditor" cols="30" rows="10"><?php echo show_value('details') ?></textarea>
        <?php check_error('details') ?>
        <input type="submit" name="btn-save" class="btn-save" value="Thêm bài viết">
    </form>
</div>