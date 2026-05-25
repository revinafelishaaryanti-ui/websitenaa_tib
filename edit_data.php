<?php

include 'koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM riwayat_edit 
ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>

<title>Riwayat Edit</title>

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
Riwayat Edit Mahasiswa
</h2>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>NIM</th>
<th>Nama Lama</th>
<th>Nama Baru</th>

<th>Jurusan Lama</th>
<th>Jurusan Baru</th>

<th>Email Lama</th>
<th>Email Baru</th>

<th>Alamat Lama</th>
<th>Alamat Baru</th>

<th>Tanggal Edit</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['nim']; ?></td>

<td><?php echo $row['nama_lama']; ?></td>
<td><?php echo $row['nama_baru']; ?></td>

<td><?php echo $row['jurusan_lama']; ?></td>
<td><?php echo $row['jurusan_baru']; ?></td>

<td><?php echo $row['email_lama']; ?></td>
<td><?php echo $row['email_baru']; ?></td>

<td><?php echo $row['alamat_lama']; ?></td>
<td><?php echo $row['alamat_baru']; ?></td>

<td><?php echo $row['tanggal_edit']; ?></td>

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