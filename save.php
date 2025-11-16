<?php
include "link.php";

$n = $_FILES["f"]["name"];
$s = $_FILES["f"]["size"];
$t = $_FILES["f"]["tmp_name"];
$ext = strtolower(pathinfo($n,PATHINFO_EXTENSION));

$allow = ["jpg","png","jpeg","pdf"];
if(in_array($ext,$allow) && $s < 2000000){
    $new = "store/".uniqid().".".$ext;
    move_uploaded_file($t,$new);
    $box->query("insert into files(path) values('$new')");
    echo "<div style='font-family:Arial;text-align:center;margin-top:80px;font-size:22px;color:#2b6bf6'>Uploaded ✔</div>";
}else{
    echo "<div style='font-family:Arial;text-align:center;margin-top:80px;font-size:22px;color:#e63946'>Error ❌</div>";
}
?>
