<?php
header('Content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "";
$dbname = "websitenaa_tib";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Koneksi gagal']);
    exit;
}

$sql = "SELECT 
    SUM(status = 'aktif') AS aktif,
    SUM(status = 'dihapus') AS dihapus,
    SUM(status = 'semua') AS semua
FROM mahasiswa";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo json_encode([
    'aktif' => (int)$row['aktif'],
    'dihapus' => (int)$row['dihapus'],
    'semua' => (int)$row['semua'],
]);

$conn->close();