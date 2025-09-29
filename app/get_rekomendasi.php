<?php
header('Content-Type: application/json');

// Mengecek apakah data POST 'judul' dan 'rating' ada
if (isset($_POST['judul']) && isset($_POST['rating']) && isset($_POST['genre'])) {
    $judul = trim($_POST['judul'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $genre = trim($_POST['genre'] ?? '');

    // Validasi: jika salah satu kosong, kirim error dalam JSON
    if ($judul === '' || $rating === '') {
        echo json_encode(['error' => 'Judul dan Rating harus diisi.']);
        exit;
    }

    // Menentukan interpreter Python
    $python = 'python';
    $script = escapeshellarg(__DIR__ . '/../rekomendasi.py');
    $arg_judul = escapeshellarg($judul);
    $arg_rating = escapeshellarg($rating);
    $arg_genre = escapeshellarg($genre);

    $command = "$python $script $arg_judul $arg_rating $arg_genre 2>&1";
    $output = shell_exec($command);

    // Decode output JSON dari Python
    $result = json_decode($output, true);

    if (json_last_error() === JSON_ERROR_NONE) {
        if (isset($result['error'])) {
            echo json_encode(["error" => $result['error']]);
        } else {
            echo json_encode($result);
        }
    } else {
        echo json_encode(["error" => "Gagal membaca output dari Python", "raw" => $output]);
    }
} else {
    echo json_encode(["error" => "Data tidak lengkap."]);
}
?>