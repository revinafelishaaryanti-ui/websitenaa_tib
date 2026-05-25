<?php
$conn = mysqli_connect("localhost", "root", "", "websitenaa_tib");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>