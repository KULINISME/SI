<?php

session_start();
require('db_connect.php');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $message = "<p style='color:red;'>Username dan password tidak boleh kosong.</p>";
    } else {
        
        try {
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username_admin = :username");
            
            // Bind parameter username
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();

            // 2. Cek apakah user ada (rowCount > 0)
            if ($stmt->rowCount() > 0) {
                
                // Ambil data user sebagai array
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($password, $user['username_admin'])) {
                    
                    $_SESSION['isAdmin'] = true;
                    
                    // Arahkan ke halaman private/aman
                    header("Location: private.php");
                    exit();
                    
                } else {
                    // Jika password salah
                    $message = "<p style='color:red;'>Login gagal! Username atau password salah.</p>";
                }
                
            } else {
                // Jika username tidak ditemukan
                $message = "<p style='color:red;'>Login gagal! Username atau password salah.</p>";
            }
            // ======================================================
            // AKHIR PERUBAHAN LOGIKA LOGIN
            // ======================================================

        } catch (PDOException $e) {
            // Tangani error koneksi atau query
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
    <title>Login Admin</title>
    <style>
        body { font-family: sans-serif; display: grid; place-items: center; min-height: 90vh; background-color: #f4f4f4; }
        form { background: #fff; border: 1px solid #ccc; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #218838; }
        p { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    
    <form action="login.php" method="POST">
        <h2>Login Admin</h2>
        
        <?php if (!empty($message)) echo $message; ?>

        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
        <p>
            Belum punya akun? <a href="register.php">Register di sini</a>
        </p>
    </form>

</body>
</html>