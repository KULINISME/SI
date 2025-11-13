<?php

session_start();
require('db_connect.php');
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $nama = $_POST['nama'] ?? '';

 
    if (empty($username) || empty($password)) {
        $message = "<p style='color:red;'>Username dan password tidak boleh kosong!</p>";
    } else {
        
        try {
            $stmtCheck = $conn->prepare("SELECT * FROM admin WHERE username_admin = :username");
            $stmtCheck->bindParam(':username', $username, PDO::PARAM_STR);
            $stmtCheck->execute();

            if ($stmtCheck->rowCount() > 0) {
                $message = "<p style='color:red;'>Username sudah terdaftar. Silakan gunakan username lain.</p>";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmtInsert = $conn->prepare("INSERT INTO admin (nama_admin,username_admin, password_admin) VALUES (:nama,:username, md5(:password))");

                $stmtInsert->bindParam(':nama', $nama, PDO::PARAM_STR);
                $stmtInsert->bindParam(':username', $username, PDO::PARAM_STR);
                $stmtInsert->bindParam(':password', $hashed_password, PDO::PARAM_STR);

                if ($stmtInsert->execute()) {
                    $message = "<p style='color:green;'>Registrasi berhasil! Silakan <a href='login.php'>login</a>.</p>";
                } else {
                    $message = "<p style='color:red;'>Registrasi gagal. Terjadi kesalahan pada database.</p>";
                }
            }

        } catch (PDOException $e) {
            $message = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <style>
        body { font-family: sans-serif; display: grid; place-items: center; min-height: 90vh; background-color: #f4f4f4; }
        form { background: #fff; border: 1px solid #ccc; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        p { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    
    <form action="register.php" method="POST">
        <h2>Registrasi Admin Baru</h2>
        
        <?php if (!empty($message)) echo $message; ?>

         <div>
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>
        </div>
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Register</button>
        <p>
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </form>

</body>
</html>