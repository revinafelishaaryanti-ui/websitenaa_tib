<?php
header('Content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_mahasiswa";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error'=>'Koneksi gagal']);
    exit;
}

$sql = "SELECT 
    (SELECT COUNT(*) FROM mahasiswa WHERE status='aktif') AS aktif,
    (SELECT COUNT(*) FROM mahasiswa WHERE status='dihapus') AS dihapus,
    (SELECT COUNT(*) FROM mahasiswa WHERE status='keluar') AS keluar";
$res_count = $conn->query($sql);
$count = $res_count->fetch_assoc();

// Ambil data mahasiswa (semua status atau hanya aktif jika perlu)
$sql_mhs = "SELECT nim, nama, jurusan, alamat FROM mahasiswa WHERE status = 'aktif' ORDER BY nim ASC";
$res_mhs = $conn->query($sql_mhs);

$mahasiswa = [];
if($res_mhs->num_rows > 0){
    while($row = $res_mhs->fetch_assoc()){
        $mahasiswa[] = $row;
    }
}

echo json_encode([
    'jumlah' => [
        'aktif' => intval($count['aktif']),
        'dihapus' => intval($count['dihapus']),
        'keluar' => intval($count['keluar'])
    ],
    'mahasiswa' => $mahasiswa
]);

$conn->close();
?>