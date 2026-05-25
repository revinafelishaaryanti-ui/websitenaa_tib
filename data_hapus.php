<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Mahasiswa Dihapus</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    padding:20px;
}

.container{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:10px;
}

.total-hapus{
    background:#dc3545;
    color:white;
    display:inline-block;
    padding:10px 20px;
    border-radius:10px;
    margin-bottom:20px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

table th{
    background:#dc3545;
    color:white;
}

tr:hover{
    background:#f1f1f1;
}

.btn-kembali{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn-kembali:hover{
    background:#2563eb;
    transform:translateY(-2px);
}
</style>
</head>

<body>

<div class="container">

<h2>Riwayat Data Mahasiswa Dihapus</h2>

<?php
$no = 1;

// query total data
$total_query = mysqli_query($conn, "
SELECT COUNT(*) AS jumlah FROM mahasiswa_hapus
");

$total_data = mysqli_fetch_assoc($total_query);

$total = $total_data['jumlah'];


// query tampil data
$query = mysqli_query($conn, "
SELECT * FROM mahasiswa_hapus
");
?>

<div class="total-hapus">
    Total Data Dihapus :
    <?php echo $total; ?>
</div>

<table>
<tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Email</th>
    <th>Alamat</th>
</tr>

<?php
while($data = mysqli_fetch_assoc($query)){
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['nim']; ?></td>
    <td><?php echo $data['nama']; ?></td>
    <td><?php echo $data['jurusan']; ?></td>
    <td><?php echo $data['email']; ?></td>
    <td><?php echo $data['alamat']; ?></td>
</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php" class="btn-kembali">
    Kembali
</a>

</div>

</body>
</html>