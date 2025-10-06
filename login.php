<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Jika form dikirim (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Data login sederhana
    $valid_user = "Admin";
    $valid_pass = "1234";

    if ($username === $valid_user && $password === $valid_pass) {
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "❌ Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Sport</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #09a9ff, #f8c307);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .login-container {
            background: #ffffffd9;
            backdrop-filter: blur(8px);
            padding: 2.5rem;
            border-radius: 16px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-bottom: 0.5rem;
            color: #0c2d57;
        }

        .login-hint {
            font-size: 0.9rem;
            color: #444;
            background: #f1f1f1b2;
            padding: 0.5rem;
            border-radius: 8px;
            margin-bottom: 1.2rem;
            border: 1px dashed #09a9ff;
        }

        label {
            font-weight: bold;
            color: #0c2d57;
        }

        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 0.6rem;
            margin-top: 0.4rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 1rem;
            transition: 0.3s;
        }

        input:focus {
            border-color: #09a9ff;
            box-shadow: 0 0 6px rgba(9, 169, 255, 0.6);
        }

        button {
            background: #09a9ff;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.6rem 2rem;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0076b6;
            transform: scale(1.05);
        }

        .message {
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .footer {
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #555;
        }

        .footer a {
            color: #0076b6;
            text-decoration: none;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔐 Login ke Dashboard</h2>
        
        <!-- Keterangan login -->
        <div class="login-hint">
            Gunakan akun berikut untuk masuk:<br>
            <b>Username:</b> Admin<br>
            <b>Password:</b> 1234
        </div>

        <?php if (!empty($error)): ?>
            <p class="message error"><?= $error ?></p>
        <?php endif; ?>
        
        <?php if (isset($_GET['pesan'])): ?>
            <?php if ($_GET['pesan'] == 'belum_login'): ?>
                <p class="message error"> Silakan login terlebih dahulu!</p>
            <?php elseif ($_GET['pesan'] == 'logout'): ?>
                <p class="message success">✅ Anda telah logout.</p>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username:</label><br>
            <input type="text" name="username" placeholder="Masukkan username" required><br>

            <label>Password:</label><br>
            <input type="password" name="password" placeholder="Masukkan password" required><br>

            <button type="submit">Masuk</button>
        </form>

        <div class="footer">
            <p>🔸 Kembali ke <a href="index.php">Beranda</a></p>
        </div>
    </div>
</body>
</html>
