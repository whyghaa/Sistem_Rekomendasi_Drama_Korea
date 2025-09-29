<?php
session_start();
include '../database/koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $sql = "SELECT * FROM pengguna WHERE username = '$username'";
        $query = mysqli_query($koneksi, $sql);
        $data = mysqli_fetch_assoc($query);

        if ($data) {
            if (password_verify($password, $data["password"])) {
                $_SESSION["id"] = $data["id_pengguna"];
                $_SESSION["username"] = $data["username"];
                $_SESSION["nama"] = $data["nama"];
                header("Location: home.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Login</title>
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
            background-color: #365A7C;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .left h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .left p {
            font-size: 14px;
            margin-bottom: 0;
            text-align: center;
        }

        .right {
            flex: 1;
            background-color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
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

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .register-link a {
            color: #365A7C;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="left">
            <h2>Selamat Datang Kembali!</h2>
            <p>Silakan masuk untuk melanjutkan<br>dan temukan rekomendasi drama Korea yang sesuai dengan kesukaanmu.</p>
        </div>
        <div class="right">
            <h2>Masuk ke Akun Anda</h2>
            <?php if (!empty($error)) { ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>
            <form method="POST" onsubmit="return validateForm()">
                <input type="text" id="username" name="username" placeholder="Username" />
                <input type="password" id="password" name="password" placeholder="Password" />
                <div class="error" id="js-error"></div>
                <button type="submit">MASUK</button>
            </form>
            <div class="register-link">
                Belum punya akun? <a href="register.php">Registrasi di sini</a>
            </div>
        </div>
    </div>
    <script>
        function validateForm() {
            const username = document.getElementById("username").value.trim();
            const password = document.getElementById("password").value.trim();
            const errorDiv = document.getElementById("js-error");

            if (username === "" || password === "") {
                errorDiv.textContent = "Username dan password tidak boleh kosong!";
                return false; // mencegah form dikirim
            }

            return true; // lanjut kirim form
        }
    </script>
</body>

</html>