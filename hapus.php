<?php
include 'koneksi.php';

$nim = $_GET['nim'];

// ambil data mahasiswa
$ambil = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");

$data = mysqli_fetch_assoc($ambil);

if($data){

    // simpan ke tabel mahasiswa_hapus
    $simpan = mysqli_query($conn,"
    INSERT INTO mahasiswa_hapus
    (nim,nama,jurusan,email,alamat,status)

    VALUES(
    '".$data['nim']."',
    '".$data['nama']."',
    '".$data['jurusan']."',
    '".$data['email']."',
    '".$data['alamat']."',
    'dihapus'
    )
    ");

    if($simpan){

        // hapus data asli
        mysqli_query($conn,"
        DELETE FROM mahasiswa
        WHERE nim='$nim'
        ");

    } else {

        die(mysqli_error($conn));

    }

}

header("Location:data.php");
exit;
?>