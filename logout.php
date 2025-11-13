<?php
session_start();
session_destroy();
echo "<h2>Anda telah logout.</h2>";
echo "<a href='login.php'>Login kembali</a>";
?>
