<?php

function redirect_to($module,$action){
    $path = "?mod=$module&act=$action";
    return header("location: $path");
}