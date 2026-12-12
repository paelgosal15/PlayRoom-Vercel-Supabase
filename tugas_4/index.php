<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$preset = [
    "Selamat datang di praktikum multimedia. Hari ini kita belajar mengubah teks menjadi suara.",
    "Kecerdasan buatan dapat membacakan teks dengan suara yang terdengar alami.",
    "PHP dapat mengambil data audio dari layanan lain lalu menyimpannya sebagai file mp3.",
    "Media interaktif membuat belajar menjadi lebih menarik dan mudah diingat."
];

$folder = __DIR__ . '/audio';
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$teks  = "";
$audio = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['preset']) && isset($preset[(int)$_POST['preset']])) {
        $teks = $preset[(int)$_POST['preset']];
    } else {
        $teks = trim($_POST['teks'] ?? '');
    }

    if ($teks === '') {
        $error = "Teks tidak boleh kosong.";
    } elseif (mb_strlen($teks) > 200) {
        $error = "Teks maksimal 200 karakter.";
    } else {
        $nama = 'tts_' . md5($teks) . '.mp3';
        $path = $folder . '/' . $nama;

        if (!file_exists($path)) {
            $url = 'https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&tl=id&q=' . urlencode($teks);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120 Safari/537.36',
                CURLOPT_REFERER        => 'https://translate.google.com/',
            ]);
            $data = curl_exec($ch);
            $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);

            if ($data === false || $kode !== 200 || strlen($data) < 500) {
                $error = "Gagal mengambil audio dari layanan suara. " . ($err ?: "Kode HTTP $kode.");
            } else {
                file_put_contents($path, $data);
            }
        }

        if ($error === "") {
            $audio = 'audio/' . $nama;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TTS Generator &amp; Flashcard Suara</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 40px 16px;
            background: #111827;
            color: #e5e7eb;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.5;
        }
        .wrap { max-width: 500px; margin: 0 auto; }
        h1 { font-size: 22px; margin: 0 0 14px; color: #f3f4f6; }
        h2 { font-size: 17px; margin: 26px 0 14px; color: #f3f4f6; }
        p.intro { color: #9ca3af; font-size: 14px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .kartu {
            text-align: left;
            background: #1f2a40;
            border: 1px solid #334155;
            border-radius: 6px;
            padding: 12px;
            color: #e5e7eb;
            font-size: 12px;
            line-height: 1.5;
            cursor: pointer;
            font-family: inherit;
        }
        .kartu:hover { background: #28364f; border-color: #0ea5e9; }
        .kartu b { display: block; margin-bottom: 4px; font-size: 12px; }
        hr { border: none; border-top: 1px solid #1f2937; margin: 26px 0 0; }
        label { display: block; font-size: 13px; margin-bottom: 8px; color: #d1d5db; }
        textarea {
            width: 100%;
            height: 90px;
            padding: 10px;
            background: #1a2234;
            border: 1px solid #334155;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
        }
        .tombol {
            width: 100%;
            margin-top: 14px;
            padding: 12px;
            background: #1394c4;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }
        .tombol:hover { background: #0e7fa8; }
        .hasil {
            margin-top: 18px;
            padding: 16px;
            background: #172033;
            border: 1px solid #263248;
            border-radius: 8px;
            text-align: center;
            font-size: 13px;
        }
        .hasil strong { display: block; margin-bottom: 10px; }
        .hasil em { display: block; margin-bottom: 14px; color: #d1d5db; }
        .hasil audio { width: 100%; }
        .hasil.gagal { color: #fca5a5; border-color: #7f1d1d; background: #2a1418; }
        .hasil.gagal .cadangan { margin-top: 10px; background: #374151; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>🔊 Flashcard &amp; Generator Suara AI (TTS)</h1>
    <p class="intro">Aplikasi web multimedia sederhana untuk mengubah teks menjadi narasi suara menggunakan PHP.</p>

    <h2>1. Pilih Preset Flashcard</h2>
    <form method="POST">
        <div class="grid">
            <?php foreach ($preset as $i => $kalimat): ?>
                <button class="kartu" type="submit" name="preset" value="<?= $i ?>">
                    <b>📕 Kartu #<?= $i + 1 ?>:</b>
                    "<?= htmlspecialchars($kalimat) ?>"
                </button>
            <?php endforeach; ?>
        </div>
    </form>

    <hr>

    <h2>2. Atau Masukkan Teks Bebas</h2>
    <form method="POST">
        <label for="teks">Teks yang ingin diubah menjadi suara:</label>
        <textarea id="teks" name="teks" maxlength="200" placeholder="Ketik teks di sini (maks. 200 karakter)"><?= htmlspecialchars($teks) ?></textarea>
        <button class="tombol" type="submit" name="generate">Generasi Suara 🎤</button>
    </form>

    <?php if ($audio): ?>
        <div class="hasil">
            <strong>Audio berhasil disintesis oleh AI!</strong>
            <em>"<?= htmlspecialchars($teks) ?>"</em>
            <audio controls src="<?= htmlspecialchars($audio) ?>"></audio>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="hasil gagal">
            <strong><?= htmlspecialchars($error) ?></strong>
            <?php if ($teks !== ''): ?>
                <button type="button" class="tombol cadangan"
                        data-teks="<?= htmlspecialchars($teks) ?>"
                        onclick="bicara(this.dataset.teks)">
                    Putar dengan suara browser
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function bicara(teks) {
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        speechSynthesis.cancel();
        speechSynthesis.speak(u);
    }
</script>
</body>
</html>