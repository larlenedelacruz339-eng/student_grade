<?php
$server ="sql107.infinityfree.com";
$username ="sql107.infinityfree.com";
$password ="LYKANADONZA";
$dbname ="if0_40218165_nadonza_lyka";

$conn = mysqli_connect($server,$username,$password,$dbname);

if(!$conn){
    die("Connect Failed:".mysqli_connect_error());
}
?>