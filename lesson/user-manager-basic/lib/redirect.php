<?php

function redirect_to($url)
{
    if(isset($url)){
         header("location: ?page=$url");
    }
}
