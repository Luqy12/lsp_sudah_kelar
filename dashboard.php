<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        .navbar {
            background-color: #0d0da0;
            padding: 16px 24px;
            color: white;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            font-size: 22px;
            margin: 0;
        }

        .navbar .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }

        .navbar a, .navbar form button {
            color: #ffffff;
            margin: 6px 10px;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
            padding: 6px 10px;
            border-radius: 6px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .navbar a:hover, .navbar form button:hover {
            background-color: #1f2937;
        }

        .theme-toggle {
            background: #4b5563;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        /* Dark Mode */
        .dark-mode {
            background-color: #111827;
            color: #f3f4f6;
        }

        .dark-mode .navbar {
            background-color: #111827;
        }

        .dark-mode .navbar a, .dark-mode .navbar form button {
            color: #d1d5db;
        }

        .dark-mode .navbar a:hover, .dark-mode .navbar form button:hover {
            background-color: #1f2937;
        }

        .dark-mode .container {
            background-color: #1f2937;
            color: #f3f4f6;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>⚡ Listrik Pascabayar</h1>
        <div class="nav-links">
            <a href="form_user.php">Input User</a>
            <a href="form_pelanggan.php">Input Pelanggan</a>
            <a href="form_penggunaan.php">Input Penggunaan</a>
            <a href="lihat_user.php">Data User</a>
            <a href="lihat_tagihan.php">Lihat Tagihan</a>
            <a href="lihat_pelanggan.php">Data Pelanggan</a>
            <button class="theme-toggle" onclick="toggleTheme()">🌓 Ganti Mode</button>
            <form action="logout.php" method="post" style="display:inline;">
                <button type="submit">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h2>Selamat Datang di Aplikasi Listrik Pascabayar</h2>
        <p>Gunakan menu navigasi di atas untuk memulai.</p>
    </div>

    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        }

        window.onload = () => {
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
            }
        };
    </script>
</body>
</html>
