<?php
session_start();
$redirect = isset($_SESSION['username']) ? 'dashboard.php' : 'login.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Memeriksa Sesi...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .spinner {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #007bff;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        h2 {
            color: #555;
        }
    </style>
    <script>
        setTimeout(function() {
            window.location.href = "<?php echo $redirect; ?>";
        }, 2000); // redirect setelah 2 detik
    </script>
</head>
<body>
    <div class="spinner"></div>
    <h2>Memeriksa status login, mohon tunggu...</h2>
</body>
</html>
