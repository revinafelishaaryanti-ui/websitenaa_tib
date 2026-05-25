a<?php

include 'koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM mahasiswa 
WHERE status='aktif'");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Mahasiswa Aktif</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
}

.container{
    margin-top:40px;
}

.card{
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container">

<div class="card p-4 shadow">

<h2 class="mb-4">
    Data Mahasiswa Aktif
</h2>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>status</th>


        </tr>

    </thead>

    <tbody>

    <?php
    $no = 1;

    while($row = mysqli_fetch_assoc($query)){
    ?>

        <tr>

            <td><?php echo $no++; ?></td>

            <td><?php echo $row['nim']; ?></td>

            <td><?php echo $row['nama']; ?></td>

            <td><?php echo $row['jurusan']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['alamat']; ?></td>

            <td><?php echo $row['status']; ?></td>


        </tr>

    <?php } ?>

    </tbody>

</table>

<a href="dashboard.php" class="btn btn-primary">
    Kembali
</a>

</div>
</div>

</body>
</html>