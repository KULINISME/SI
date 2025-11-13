<?php
// db_connect.php
// Koneksi ke database dengan PDO + error handling

$host = 'localhost';
$dbname = 'ppdb';   // ganti sesuai nama database kamu
$username = 'root';     // default XAMPP
$password = '';         // kosongkan jika tidak ada password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Atur mode error agar muncul exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Nonaktifkan emulated prepared statements (lebih aman)
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
