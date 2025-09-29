<?php
session_start();
include '../database/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['judul_input'] = $_POST['judul'];
    $_SESSION['rating_input'] = $_POST['rating'];
}

// Cek apakah user sudah login
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Drama Korea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f1f1;
        }

        .form-section,
        .result-section {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .form-title,
        .result-title {
            background-color: #365A7C;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
        }

        .recommendation-box {
            background-color: white;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background-color: #365A7C;
            color: white;
        }

        .btn-custom:hover {
            background-color: #2c4a64;
            color: white;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg" style="background-color: #365A7C;">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="#">Beranda</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white fw-bold">Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                <a href="logout.php" class="btn btn-light">Keluar</a>
            </div>
        </div>
    </nav>


    <div class="container mt-4">
        <!-- Form Input -->
        <div class="form-section">
            <div class="form-title">Rekomendasi Drama Korea</div>
            <form id="formRekomendasi" class="mt-3">
                <div class="mb-3">
                    <label for="judul" class="form-label fw-bold">Judul Drama Yang Sudah Ditonton</label>
                    <input type="text" class="form-control" id="judul" name="judul"
                        placeholder="Contoh: Crash Landing on You">
                </div>
                <div class="mb-3">
                    <label for="genre" class="form-label fw-bold">Genre</label>
                    <input type="text" class="form-control" id="genre" name="genre"
                        placeholder="Contoh: Thriler, Aksi ">
                </div>
                <div class="mb-3">
                    <label for="rating" class="form-label fw-bold">Rating</label>
                    <input type="text" class="form-control" id="rating" name="rating" placeholder="Contoh: 7.5">
                </div>
                <button type="submit" name="cari" class="btn btn-custom w-100">Cari Rekomendasi</button>
            </form>
            <div id="hasil-rekomendasi" class="mt-4"></div>
        </div>
        <div class="form-section">
            <div class="form-title">Hasil Rekomendasi</div>
            <div id="kotak-hasil-rekomendasi" class="mt-4"></div>
            <script>
                $('#formRekomendasi').submit(function (e) {
                    e.preventDefault();
                    var judul = $('#judul').val().trim();
                    var genre = $('#genre').val().trim();
                    var rating = $('#rating').val().trim();

                    // Validasi input kosong
                    if (judul === '' || genre === '' || rating === '') {
                        $('#kotak-hasil-rekomendasi').html('<div class="alert alert-warning">Judul, Genre, dan Rating harus diisi semua.</div>');
                        return;
                    }

                    // Kirim ke PHP jika valid
                    $.post('get_rekomendasi.php', { judul: judul, genre: genre, rating: rating }, function (response) {
                        if (response.error) {
                            $('#kotak-hasil-rekomendasi').html('<div class="alert alert-danger">' + response.error + '</div>');
                        } else {
                            let html = '<div class="row mt-3 justify-content-center">';
                            response.rekomendasi.forEach((r) => {
                                html += `
                    <div class="col-md-4 mb-3">
                        <div class="recommendation-box h-100">
                            <a href="detail.php?judul=${encodeURIComponent(r.judul)}" class="text-decoration-none text-dark">
                                <strong>${r.judul}</strong><br>
                                ${r.genre}<br>
                                ⭐${r.rating}<br>
                            </a>
                        </div>
                    </div>
                `;
                            });
                            html += '</div>';
                            $('#kotak-hasil-rekomendasi').html(html);
                        }
                    }, 'json');
                });
            </script>
        </div>
    </div>
</body>

</html>