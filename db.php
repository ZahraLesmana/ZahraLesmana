<?php
$host = "localhost";
$user = "root"; // ganti sesuai username MySQL kamu
$pass = "";     // ganti sesuai password MySQL kamu
$db   = "zahra"; // <- diganti

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
