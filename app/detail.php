<?php
include '../database/koneksi.php';

$judul = $_GET['judul'] ?? '';
$data_drakor = [];

// Buka file dataset kdrama.csv
if (($handle = fopen('../kdrama.csv', 'r')) !== false) {
    $header = fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $row_data = array_combine($header, $row);
        if (trim($row_data['Judul']) === trim($judul)) {
            $data_drakor = $row_data;
            break;
        }
    }
    fclose($handle);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Drama Korea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f1f1;
        }

        .navbar {
            background-color: #365A7C;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #e0e0e0;
        }

        .detail-container {
            max-width: 1000px;
            margin: 30px auto;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .detail-header {
            background-color: #365A7C;
            padding: 20px;
            text-align: center;
        }

        .detail-title {
            font-size: 25px;
            font-weight: bold;
            color: white;
            margin: 0;
        }

        .detail-body {
            padding: 20px 20px;
            text-align: center;
            font-weight: 500;
            color: #365A7C;
        }

        .detail-body div {
            margin-bottom: 12px;
        }

        .judul-drakor {
            font-size: 25px;
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">Beranda</a>
        </div>
    </nav>

    <!-- Detail Card -->
    <div class="detail-container">
        <div class="detail-header">
            <h2 class="detail-title">Detail Drama Korea</h2>
        </div>
        <div class="detail-body">
            <?php if (!empty($data_drakor)): ?>
                <div><span class="judul-drakor"><?= htmlspecialchars($data_drakor['Judul']) ?></span></div>
                <div><strong>Tahun:</strong> <?= htmlspecialchars($data_drakor['Tahun']) ?></div>
                <div><strong>Genre:</strong> <?= htmlspecialchars($data_drakor['Genre']) ?></div>
                <div><strong>Total Episode:</strong> <?= htmlspecialchars($data_drakor['Total Episode']) ?></div>
                <div><strong>Rating Usia:</strong> <?= htmlspecialchars($data_drakor['Rating Usia']) ?></div>
                <div><strong>Pemeran:</strong> <?= htmlspecialchars($data_drakor['Pemeran']) ?></div>
                <div><strong>Sutradara:</strong> <?= htmlspecialchars($data_drakor['Sutradara']) ?></div>
                <div><strong>Penulis:</strong> <?= htmlspecialchars($data_drakor['Penulis']) ?></div>
                <div><strong>Rating:⭐</strong> <?= htmlspecialchars($data_drakor['Rating']) ?></div>
                <div><strong>Synopsis:</strong> <?= nl2br(htmlspecialchars($data_drakor['Synopsis'])) ?></div>
                <div><strong>Platform Streaming:</strong> <?= htmlspecialchars($data_drakor['Platform Streaming']) ?></div>
                <div><strong>Link Drakor.Net:</strong>
                    <a href="<?= htmlspecialchars($data_drakor['Link Drakor.Net']) ?>" target="_blank">Klik di sini</a>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">Data tidak ditemukan.</div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>