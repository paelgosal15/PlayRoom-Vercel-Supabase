<?php
include 'koneksi.php';

$pesan = "";

if (isset($_POST['upload'])) {
    $judul = mysqli_real_escape_string($koneksi, trim($_POST['judul']));
    $file  = $_FILES['file'];

    $diizinkan = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp3', 'wav', 'ogg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesan = "Upload gagal, coba lagi.";
    } elseif (!in_array($ext, $diizinkan)) {
        $pesan = "Format file tidak didukung.";
    } elseif ($file['size'] > 10 * 1024 * 1024) {
        $pesan = "Ukuran file maksimal 10 MB.";
    } else {
        $namaBaru = uniqid() . "." . $ext;

        if (move_uploaded_file($file['tmp_name'], "uploads/" . $namaBaru)) {
            $tipe   = strtoupper($ext === 'jpg' ? 'JPEG' : $ext);
            $ukuran = $file['size'];

            mysqli_query($koneksi, "INSERT INTO aset (judul, nama_file, tipe, ukuran)
                                    VALUES ('$judul', '$namaBaru', '$tipe', $ukuran)");
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan file ke folder uploads.";
        }
    }
}

$data = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY id ASC");
$audio = ['MP3', 'WAV', 'OGG'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Aset Multimedia</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f8; margin: 0; padding: 40px 16px; }
        .container { max-width: 720px; margin: 0 auto; background: #fff; padding: 24px 28px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h2 { margin-top: 0; }
        label { display: block; font-weight: bold; font-size: 14px; margin: 14px 0 6px; }
        input[type=text] { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 18px; background: #007bff; color: #fff; border: none; padding: 9px 16px; border-radius: 4px; font-weight: bold; cursor: pointer; }
        button:hover { background: #0069d9; }
        hr { margin: 26px 0; border: none; border-top: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #007bff; color: #fff; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #e5e5e5; vertical-align: middle; }
        td img { width: 60px; height: 50px; object-fit: cover; border-radius: 3px; }
        audio { width: 160px; height: 32px; }
        .pesan { background: #ffe5e5; color: #b30000; padding: 8px 12px; border-radius: 4px; margin-top: 12px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Upload Aset Game &amp; Web Multimedia</h2>

    <?php if ($pesan): ?>
        <div class="pesan"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Judul / Nama Aset:</label>
        <input type="text" name="judul" placeholder="Contoh: Background Musik / Karakter Sprite" required>

        <label>Pilih File (Gambar/Audio):</label>
        <input type="file" name="file" accept="image/*,audio/*" required>

        <button type="submit" name="upload">Upload Aset</button>
    </form>

    <hr>

    <h3>Daftar Aset Tersimpan di Server</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Preview / Media</th>
            <th>Judul</th>
            <th>Tipe</th>
            <th>Ukuran</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <?php if (in_array($row['tipe'], $audio)): ?>
                    <audio controls src="uploads/<?= htmlspecialchars($row['nama_file']) ?>"></audio>
                <?php else: ?>
                    <img src="uploads/<?= htmlspecialchars($row['nama_file']) ?>" alt="">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['tipe']) ?></td>
            <td><?= number_format($row['ukuran'] / 1024, 2) ?> KB</td>
            <td><a href="uploads/<?= htmlspecialchars($row['nama_file']) ?>" target="_blank">Buka File</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
