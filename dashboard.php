<?php
session_start();

$message = ""; // ✅ INI WAJIB ADA

if(!isset($_SESSION['username'])){
    header("Location: masuk.php");
    exit;
}

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "websitenaa_tib";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

/* =========================
   HITUNG DATA (SUDAH RAPI)
========================= */

// TOTAL DATA
$jumlah_total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS jumlah FROM mahasiswa"
))['jumlah'];

// DATA AKTIF (hanya yang status aktif)
$jumlah_aktif = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS jumlah FROM mahasiswa WHERE status='aktif'"
))['jumlah'];

// DATA EDIT
$jumlah_edit = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS jumlah FROM riwayat_edit"
))['jumlah'];

// DATA HAPUS
$jumlah_dihapus = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS jumlah FROM mahasiswa WHERE status='dihapus'"
))['jumlah'];

/* =========================
   AMBIL DATA MAHASISWA AKTIF
========================= */
$query = mysqli_query($conn,
"SELECT * FROM mahasiswa WHERE status='aktif'"
);

?>
<?php
// HITUNG DATA EDIT
$sql_edit = "SELECT COUNT(*) AS jumlah FROM riwayat_edit";
$res_edit = mysqli_query($conn, $sql_edit);
$data_edit = mysqli_fetch_assoc($res_edit);
$jumlah_edit = $data_edit['jumlah'];?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- ===== Kotak Informasi Jumlah Mahasiswa ===== -->

</head>
<body>

<div class="main">

    <div class="card">
        <h1>Selamat Datang Admin</h1>
        <p>Sistem Informasi Mahasiswa</p>
    </div>

</div>


<div class="sidebar">

    <h2>CRUD LOGIN</h2>

    <ul>
        <li>
            <a href="dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="data.php">
                📚 Data
            </a>
        </li>

        <li>
            <a href="logout.php">
                🚪 Logout
            </a>
        </li>
    </ul>

</div>
<div class="container">
    <div class="card shadow-sm">

        <hr>

        <!-- Tampilkan pesan jika ada -->
        <?php if(!empty($message)): ?>
            <div class="alert alert-info">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <style>
.card-container{
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.info-card{
    width: 250px;
    height: 140px;
    border-radius: 15px;
    padding: 20px;
    color: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    display: flex;
    flex-direction: column;
    justify-content: center;

    transition: 0.3s;
}

.info-card:hover{
    transform: translateY(-5px);
}

.bg-hijau{
    background: linear-gradient(135deg,#22c55e,#16a34a);
}

.bg-merah{
    background: linear-gradient(135deg,#ef4444,#dc2626);
}

.bg-kuning{
    background: linear-gradient(135deg,#facc15,#eab308);
}

.bg-biru{
    background: linear-gradient(135deg,#3b82f6,#2563eb);
}

/* SIDEBAR AESTHETIC */

.sidebar{
    width: 250px;
    height: 100vh;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);

    border-right: 1px solid rgba(255,255,255,0.2);

    position: fixed;
    left: 0;
    top: 0;

    padding: 30px 20px;

    box-shadow: 0 8px 32px rgba(31,38,135,0.1);
}

/* JUDUL */

.sidebar h1 {
    color: white;
    text-align: center;
    font-size: 50px;
    font-family: 'Bebas Neue', sans-serif;
    letter-spacing: 3px;
}

.sidebar h2{
    color: #7dd3fc;
    font-size: 35px;
    font-weight: bold;

    margin-bottom: 50px;
}

/* MENU */

.sidebar ul{
    list-style: none;
    padding: 0;
}

.sidebar ul li{
    margin-bottom: 20px;
}

.sidebar ul li a{
    text-decoration: none;

    color: #374151;
    font-size: 20px;
    font-weight: 600;

    display: flex;
    align-items: center;
    gap: 12px;

    padding: 14px 18px;

    border-radius: 16px;

    transition: 0.3s;
}

/* HOVER */

.sidebar ul li a:hover{

    background: linear-gradient(
    135deg,
    #f9a8d4,
    #c4b5fd
    );

    color: white;

    transform: translateX(5px);

    box-shadow: 0 5px 15px rgba(236,72,153,0.3);
}

/* CONTENT */

.container{
    margin-left: 270px;
}

/* BACKGROUND WEBSITE */

body{
    background: linear-gradient(
    135deg,
    #fdf2f8,
    #eef2ff
    );
}

/* BUTTON SIMPAN */

.btn-simpan{
    background: linear-gradient(135deg,#60a5fa,#7c3aed);

    border: none;
    color: white;

    padding: 12px 28px;

    border-radius: 14px;

    font-size: 16px;
    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

    box-shadow: 0 5px 15px rgba(96,165,250,0.3);
}

.btn-simpan:hover{
    transform: translateY(-3px);

    box-shadow: 0 8px 20px rgba(124,58,237,0.4);
}

/* BUTTON LOGOUT */

.btn-logout{

background: linear-gradient(135deg,#ef4444,#dc2626);

color:white;

padding:12px 20px;

border-radius:12px;

text-decoration:none;

font-weight:bold;

transition:0.3s;

display:inline-block;
}

.btn-logout:hover{

transform:translateY(-2px);

box-shadow:0 5px 15px rgba(239,68,68,0.3);

color:white;
}


</style>

<div class="card-container">

<a href="data.php" style="text-decoration:none;">

<div class="info-card bg-hijau">

    <h5>Data Total</h5>

    <h1>
    <?php echo $jumlah_total; ?>
</h1>
</div>

</a>

    <a href="aktif.php" style="text-decoration:none;">

<div class="info-card bg-merah">

    <h5>Data Aktif</h5>

    <h1>
        <?php echo $jumlah_aktif; ?>
    </h1>

</div>

</a>

    <a href="edit_data.php" style="text-decoration:none;">

<div class="info-card bg-kuning">

    <h5>Data Edit</h5>

    <h1>
    <?php echo $jumlah_edit; ?>
    </h1>

</div>

</a>

<a href="data_hapus.php" style="text-decoration:none;">

<div class="info-card bg-biru">

    <h5>Data Hapus</h5>

    <h1>
        <?php echo $jumlah_dihapus; ?>
    </h1>

</div>

</a>

</div>

        <h4>Tambah Mahasiswa</h4>

        <script>
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault(); // cegah form submit reload halaman

    const formData = new FormData(this);

    fetch('simpan.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) // pastikan simpan.php mengembalikan JSON
    .then(data => {
        if(data.status === 'success'){
            alert('Data mahasiswa berhasil disimpan!');

            // Reset form
            this.reset();
            this.classList.remove('was-validated');

            // Fetch ulang jumlah mahasiswa dan update kotak info
            fetch('jumlah_mahasiswa.php')
            .then(res => res.json())
            .then(jumlah => {
              document.getElementById('jml-aktif').textContent = jumlah.aktif;
              document.getElementById('jml-dihapus').textContent = jumlah.dihapus;
              document.getElementById('jml-keluar').textContent = jumlah.keluar;
            });

            // Optional: reload data tabel mahasiswa atau gunakan AJAX juga untuk tabel
            location.reload(); // atau implementasi reload tabel via AJAX
        } else {
            alert('Gagal menyimpan data: ' + data.message);
        }
    })
    .catch(err => alert('Error: ' + err.message));
});
</script>


        <!-- Form submit ke file simpan.php -->
        <form action="simpan.php" method="POST" class="row g-3 needs-validation" novalidate>
            <div class="col-md-6">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" required />
                <div class="invalid-feedback">Mohon masukkan NIM.</div>
            </div>

            <div class="col-md-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required />
                <div class="invalid-feedback">Mohon masukkan Nama.</div>
            </div>

            <div class="col-md-6">
                <label for="jurusan" class="form-label">Jurusan</label>
                <input type="text" class="form-control" id="jurusan" name="jurusan" required />
                <div class="invalid-feedback">Mohon masukkan Jurusan.</div>
            </div>

            <div class="col-md-6">
                <label for="jurusan" class="form-label">email</label>
                <input type="text" class="form-control" id="email" name="email" required />
                <div class="invalid-feedback">Mohon masukkan email.</div>
            </div>

            <div class="col-md-6">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                <div class="invalid-feedback">Mohon masukkan Alamat.</div>
            </div>

            <div class="col-md-6">
                <label for="jurusan" class="form-label">status</label>
                <input type="text" class="form-control" id="status" name="status" required />
                <div class="invalid-feedback">Mohon masukkan status.</div>
            </div>

            <div class="col-12 d-flex gap-3 mt-3">

    <button type="submit" class="btn-simpan">
        ✨ Simpan
    </button>

</div>
       
        </form>


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

</body>
</html>

<?php
$conn->close();
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#4facfe;
    position:fixed;
    padding-top:30px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:40px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

.main{
    margin-left:250px;
    padding:40px;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.sidebar h1 {
    font-family: 'Bebas Neue', sans-serif;
}

</style>

</head>
<body>

<div class="sidebar">

    <h2>ADMIN</h2>

    <div class="sidebar">

    <h2>CRUD LOGIN</h2>
    <head>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
</head>

    <ul>
        <li>
            <a href="dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="data.php">
                📚 Data
            </a>
        </li>

        <li>
        <a href="logout.php">
    🚪 Logout
</a>
        </li>
    </ul>

</div>
</div>


</body>
</html>