<?php
$servername = "localhost" ;
$username = "root" ;
$password = "";
$dbname = "db-akademik";

$conn = new mysqli($servername, $username, $password, $dbname);

if(!$conn){
    die("koneksi gagal" . mysqli_connect_error());
}

?>