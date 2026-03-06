<?php

function check_error($feild)
{
    global $error;
    if (isset($error[$feild])) echo "<span> $error[$feild] </span>";
}

function check_title($title)
{
    global $error;
    if (empty($title)) {
        $error['title'] = '*Không để trống tiêu đề bài viết';
    } else {
        if (strlen($title) < 5 || strlen($title) > 200) {
            $error['title'] = '*Tối thiểu từ 5 - 200 kí tự';
        } else {
            $pattern = "/^[\p{L}\p{N}\s!?,]{5,200}$/u";
            if (!preg_match($pattern, $title)) {
                $error['title'] = '*Chứa kí tự không hợp lệ @#$%^&*()';
            }
        }
    }
}

function check_desc($desc)
{
    global $error;
    if (empty($desc)) {
        $error['desc'] = '*Không để trống mô tả';
    } else {
        if (strlen($desc) < 5 || strlen($desc) > 200) {
            $error['desc'] = '*Tối thiểu từ 5 - 200 kí tự';
        } else {
            $pattern = "/^[\p{L}\p{N}\s!?,]{5,200}$/u";
            if (!preg_match($pattern, $desc)) {
                $error['desc'] = '*Chứa kí tự không hợp lệ !@#$%^&*()';
            }
        }
    }
}

function check_details($details)
{
    global $error;
    if (empty($details)) {
        $error['details'] = '*Không để trống nội dung';
    } else {
        if (strlen($details) > 3000) {
            $error['details'] = '*Không quá 3000 kí tự';
        } else {
            $pattern = "/^[\p{L}\p{N}\s\p{P}\p{S}]{1,3000}$/u";
            if (!preg_match($pattern, $details)) {
                $error['details'] = '*Chứa kí tự không hợp lệ !@#$%^&*()';
            }
        }
    }
}

function show_value($feild){
    global $$feild;
    if(isset($$feild)) return $$feild;
}