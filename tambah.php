<?php

$conn = mysqli_connect("localhost","root","","websitenaa_tib");

if(isset($_POST['simpan'])){

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $gmail = $_POST['gmail'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];

    $query = mysqli_query($conn,"INSERT INTO mahasiswa
    (nim,nama,jurusan,gmail,alamat,status)

    VALUES
    ('$nim','$nama','$jurusan','$gmail','$alamat','$status')
    ");

    if($query){
        echo "<script>window.location='dashboard.php';</script>";
    }else{
        echo mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Mahasiswa</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
}

.form-box{
    width:500px;
    background:white;
    margin:50px auto;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#4facfe;
    color:white;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2196f3;
}

</style>

</head>
<body>

<div class="form-box">

<h2>Tambah Data Mahasiswa</h2>

<form method="POST" action="">

<input type="text" name="nim" placeholder="Masukkan NIM" required>

<input type="text" name="nama" placeholder="Masukkan Nama" required>

<input type="text" name="jurusan" placeholder="Masukkan Jurusan" required>

<input type="text" name="gmail" placeholder="Masukkan gmail" required>

<input type="text" name="status" placeholder="Masukkan Status" required>

<input type="text" name="alamat" placeholder="Masukkan Alamat" required>

<button type="submit" name="simpan">
Simpan Data
</button>

</form>

</div>

</body>
</html>