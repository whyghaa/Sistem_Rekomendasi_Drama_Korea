<?php
include '../database/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($koneksi, $_POST["nama"]);
    $username = mysqli_real_escape_string($koneksi, $_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO pengguna (nama, username, password) VALUES ('$nama', '$username', '$password')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        echo "Registrasi gagal: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Registrasi</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f0f2f5;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            display: flex;
            width: 900px;
            height: 550px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            overflow: hidden;
        }

        .left {
            flex: 1;
            background-color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #365A7C;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input {
            margin-bottom: 20px;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 30px;
            outline: none;
        }

        button {
            padding: 12px;
            border: none;
            border-radius: 30px;
            background-color: #365A7C;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #2c4a64;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: #365A7C;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .right {
            flex: 1;
            background-color: #365A7C;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .right h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .right p {
            font-size: 14px;
            text-align: center;
            max-width: 300px;
            line-height: 1.5;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Form Registrasi -->
        <div class="left">
            <h2>Buat Akun Baru</h2>
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Lengkap" required />
                <input type="text" name="username" placeholder="Username" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit">REGISTRASI</button>
            </form>
            <div class="login-link">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </div>

        <!-- Panel Sambutan -->
        <div class="right">
            <h2>Selamat Datang!</h2>
            <p>Akunmu berhasil dibuat! Masuk dan temukan rekomendasi drama Korea terbaik yang sesuai dengan seleramu.
            </p>
        </div>
    </div>
</body>

</html>