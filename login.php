<?php
session_start();
require_once 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // untuk produksi: gunakan password_hash & verify

    try {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = :username AND password = :password");
        $stmt->execute([
            ':username' => $username,
            ':password' => $password
        ]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Login gagal! Username atau Password salah.');</script>";
        }
    } catch (PDOException $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <style>
        :root {
            --bg-color: #f2f2f2;
            --text-color: #000;
            --form-bg: #fff;
            --button-bg: #007bff;
            --button-hover: #0056b3;
        }

        body.dark-mode {
            --bg-color: #1e1e1e;
            --text-color: #f0f0f0;
            --form-bg: #2c2c2c;
            --button-bg: #4e9af1;
            --button-hover: #007bff;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            transition: all 0.3s ease-in-out;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .top-bar {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .toggle-mode {
            background: transparent;
            border: 2px solid var(--button-bg);
            padding: 8px 15px;
            color: var(--text-color);
            border-radius: 5px;
            cursor: pointer;
        }

        .toggle-mode:hover {
            background: var(--button-bg);
            color: white;
        }

        form {
            background: var(--form-bg);
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        input {
            padding: 10px;
            margin: 10px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 20px;
            background: var(--button-bg);
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: var(--button-hover);
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: gray;
            text-align: center;
        }

        .register-link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
        }

        .register-link a {
            color: var(--button-bg);
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Dark Mode Toggle -->
    <div class="top-bar">
        <button class="toggle-mode" onclick="toggleDarkMode()">Dark Mode </button>
    </div>

    <!-- Form Login -->
    <form method="POST">
        <h2>Login Admin</h2>
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Buat Akun Admin Baru</a>
        </div>
    </form>

    <!-- Footer -->
    <div class="footer">
        &copy; 2025 Daffa Luqyana Ryanaf | 17220349 | LSP Sertifikasi
    </div>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode') ? 'enabled' : 'disabled');
        }

        window.onload = function () {
            if (localStorage.getItem('darkMode') === 'enabled') {
                document.body.classList.add('dark-mode');
            }
        };
    </script>
</body>
</html>
