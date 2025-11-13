<?php
session_start();

if (!isset($_SESSION['isAdmin'])) {
    echo "<h2 style='color:red;'>Akses ditolak! Halaman ini bersifat PRIVATE.</h2>";
    echo "<p><a href='login.php'>Login terlebih dahulu</a></p>";
    exit();
}
?>
