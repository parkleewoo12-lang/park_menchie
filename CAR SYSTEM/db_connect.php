<?php
$server ="sql305.infinityfree.com";
$username ="if0_40216940 ";
$password ="Menchie011";
$dbname ="if0_40216940_jp_carshow_db";

$conn = mysqli_connect($server,$username,$password,$dbname);

if(!$conn){
    die("Connect Failed:".mysqli_connect_error());
}
?>