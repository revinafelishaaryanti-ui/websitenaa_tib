<?php

$conn = new mysqli("localhost","root","","websitenaa_tib");

$nim_lama = $_POST['nim_lama'];

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];
$status = $_POST['status'];


// AMBIL DATA LAMA
$ambil = mysqli_query($conn,
"SELECT * FROM mahasiswa WHERE nim='$nim_lama'"
);

$data_lama = mysqli_fetch_assoc($ambil);


// SIMPAN KE RIWAYAT EDIT
mysqli_query($conn,

"INSERT INTO riwayat_edit(

nim,

nama_lama,nama_baru,

jurusan_lama,jurusan_baru,

email_lama,email_baru,

alamat_lama,alamat_baru

)

VALUES(

'$nim',

'".$data_lama['nama']."','$nama',

'".$data_lama['jurusan']."','$jurusan',

'".$data_lama['email']."','$email',

'".$data_lama['alamat']."','$alamat'

)"
);


// UPDATE DATA
$sql = "UPDATE mahasiswa SET

nim='$nim',
nama='$nama',
jurusan='$jurusan',
email='$email',
alamat='$alamat',
status='$status'

WHERE nim='$nim_lama'";


if($conn->query($sql) === TRUE){

    header("Location: data.php");

} else {

    echo "Gagal update";

}

?>