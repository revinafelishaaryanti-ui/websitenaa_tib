<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$status = $_POST['status'];

$sql = "INSERT INTO mahasiswa 
(nim,nama,jurusan,email,alamat,status)

VALUES

('$nim','$nama','$jurusan',
'$email','$alamat','$status')";

$simpan = mysqli_query($conn, $sql);

if($simpan){

    header("Location: dashboard.php?status=sukses");

}else{

    echo "Gagal menyimpan data: " . mysqli_error($conn);

}
?>