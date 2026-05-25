<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Halaman Data</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
}

/* HEADER */

.header{
    width:100%;
    padding:20px 40px;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h1{
    color:#333;
}

.btn-tambah{
    display:inline-block;
    margin-top:5px;
    margin-left:10px;

    padding:10px 20px;

    background:#3b82f6;
    color:white;

    text-decoration:none;

    border-radius:10px;

    font-weight:bold;

    transition:0.3s;
}

/* CONTENT */

.container{
    padding:40px;
}

.card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* TABLE */

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table thead{
    background:#4facfe;
    color:white;
}

table th{
    padding:18px;
    text-align:left;
    font-size:16px;
}

table td{
    padding:18px;
    border-bottom:1px solid #eee;
    color:#444;
}

table tr:hover{
    background:#f8fbff;
    transition:0.3s;
}


/* BUTTON */

..btn-edit{
    background: linear-gradient(135deg,#22c55e,#16a34a);

    color:white;

    padding:8px 16px;

    border-radius:10px;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;

    border:none;
}

.btn-edit:hover{

    transform:translateY(-2px);

    box-shadow:0 5px 15px rgba(34,197,94,0.3);

    color:white;
}

.btn-hapus{
    background: linear-gradient(135deg,#ef4444,#dc2626);

    color: white;

    padding: 8px 16px;

    border-radius: 10px;

    text-decoration: none;

    font-weight: 600;

    transition: 0.3s;
}

.btn-hapus:hover{
    transform: translateY(-2px);

    box-shadow: 0 5px 15px rgba(239,68,68,0.3);
}
/* RESPONSIVE */

@media(max-width:768px){

    .container{
        padding:20px;
    }

    table{
        font-size:13px;
    }

}

.btn-kembali{
    display:inline-block;
    margin-top:5px;
    margin-left:10px;

    padding:10px 20px;

    background:#3b82f6;
    color:white;

    text-decoration:none;

    border-radius:10px;

    font-weight:bold;

    transition:0.3s;
}

</style>

</head>
<body>

<div class="header">
    <h1>📊 Data mahasiswa</h1>

    <br>

    <div class="d-flex gap-3">
    <a href="dashboard.php" class="btn-kembali">← Kembali</a>
    <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>
</div>
</div>

<div class="container">

    <div class="card">

    
        <table>

            <thead>
                <tr>
                    <th>Nim</th>
                    <th>Nama</th>
                    <th>jurusan</th>
                    <th>email</th>
                    <th>alamat</th>
                    <th>status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
$conn = mysqli_connect("localhost","root","","websitenaa_tib");

$data = mysqli_query($conn,"SELECT * FROM mahasiswa");
while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['jurusan']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><?php echo $row['status']; ?></td>
    
    <td>
    <a href="edit.php?nim=<?php echo $row['nim']; ?>" 
style="
background:#22c55e;
color:white;
padding:8px 16px;
border-radius:8px;
text-decoration:none;
display:inline-block;
font-weight:bold;
">

     Edit

</a>
        <td>
        <a href="hapus.php?nim=<?php echo $row['nim']; ?>" 
class="btn-hapus"
onclick="return confirm('Yakin ingin hapus?')">

    Hapus

</a>
</td>
    </td>
</tr>

<?php } ?>

        </table>

    </div>

</div>

</body>
</html>