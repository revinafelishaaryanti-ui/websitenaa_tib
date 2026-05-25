<?php

$conn = new mysqli("localhost","root","","websitenaa_tib");

if(isset($_GET['nim'])){

    $nim = $_GET['nim'];

    $query = mysqli_query($conn,
    "SELECT * FROM mahasiswa WHERE nim='$nim'");

    $row = mysqli_fetch_assoc($query);

} else {

    echo "NIM tidak ditemukan";
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="container mt-5">

<h2>Edit Data Mahasiswa</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="nim_lama"
    value="<?php echo $row['nim']; ?>">

    <div class="mb-3">

        <label>NIM</label>

        <input type="text" 
        name="nim"
        class="form-control"

        value="<?php echo $row['nim']; ?>">

    </div>

    <div class="mb-3">

        <label>Nama</label>

        <input type="text"
        name="nama"
        class="form-control"

        value="<?php echo $row['nama']; ?>">

    </div>

    <div class="mb-3">

        <label>Jurusan</label>

        <input type="text"
        name="jurusan"
        class="form-control"

        value="<?php echo $row['jurusan']; ?>">

    </div>

    <div class="mb-3">

        <label>Email</label>

        <input type="text"
        name="email"
        class="form-control"

        value="<?php echo $row['email']; ?>">

    </div>

    <div class="mb-3">

        <label>Alamat</label>

        <textarea name="alamat"
        class="form-control"><?php echo $row['alamat']; ?></textarea>

    </div>

    <div class="mb-3">

        <label>Status</label>

        <input type="text"
        name="status"
        class="form-control"

        value="<?php echo $row['status']; ?>">

    </div>

    <button type="submit"
    class="btn btn-primary">

        Update

    </button>

</form>

</body>
</html>
        

                