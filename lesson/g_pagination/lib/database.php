<?php

// Kết nối cơ sở dữ liệu
function db_connect($database)
{
    global $conn;
    $conn = mysqli_connect(
        $database['hostname'],
        $database['username'],
        $database['password'],
        $database['dataname']
    );
    if (!$conn) echo "Kết nối không thành công";
}

// Hàm lấy mảng dữ liệu
function db_fetch_array($query_string)
{
    global $conn;
    $result = mysqli_query($conn, $query_string);
    $arr = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $arr[] = $row;
    }
    return $arr;
}

// Hàm lấy 1 dòng dữ liệu
function db_fetch_row($query_string)
{
    global $conn;
    $result = mysqli_query($conn, $query_string);
    $row = mysqli_fetch_assoc($result);
    return $row;
}

// Hàm thêm dữ liệu
function db_insert($table, $arr_data)
{
    global $conn;
    $table = " `tbl_users` ";
    $value_feild = "('" . join("','", $arr_data) . "')";
    $arr_data = array_keys($arr_data);
    $column_feild = "(`" . join("`,`", $arr_data) . "`)";
    $sql = "INSERT INTO" . "$table" . "$column_feild" . " VALUES " . "$value_feild";
    mysqli_query($conn, $sql);
}

// Hàm xóa dữ liệu
function db_delete($table, $where)
{
    global $conn;
    $table = " `$table` ";
    $sql = "DELETE FROM $table WHERE $where";
    mysqli_query($conn, $sql);
}

// Hàm cập nhật dữ liệu
function db_update($table, $column, $where)
{
    global $conn;
    $table = " `$table` ";
    $column = " $column ";
    $sql = "UPDATE $table SET $column WHERE $where";
    mysqli_query($conn, $sql);
}

// Hàm đếm tổng số lượng đòng
function db_num_row($query_string){
    global $conn;
    $sql = mysqli_query($conn,$query_string);
    $rows = mysqli_num_rows($sql);
    return $rows;
}