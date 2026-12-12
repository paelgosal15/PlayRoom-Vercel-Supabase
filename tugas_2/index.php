<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$hasil = null;
$error = "";
$input = "";

function bersihkanTarget($teks) {
    $teks = trim($teks);
    $teks = preg_replace('#^https?://#i', '', $teks);
    $teks = explode('/', $teks)[0];
    $teks = explode(':', $teks)[0];
    return strtolower($teks);
}

function ambilRespon($url, $metode) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_NOBODY         => ($metode === 'HEAD'),
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT      => 'AI-Network-Scanner/1.0',
    ]);
    $respon = curl_exec($ch);
    $info   = curl_getinfo($ch);
    $err    = curl_error($ch);
    curl_close($ch);
    return [$respon, $info, $err];
}

function prediksiHardware($server) {
    $aturan = [
        'cloudflare'    => 'Edge CDN Network (Distributed Proxy)',
        'cloudfront'    => 'AWS CloudFront (Edge CDN)',
        'gws'           => 'Infrastruktur Google (Cloud)',
        'google'        => 'Infrastruktur Google (Cloud)',
        'vercel'        => 'Serverless / Edge Platform (Vercel)',
        'netlify'       => 'Serverless / Edge Platform (Netlify)',
        'litespeed'     => 'Shared / Cloud Hosting dengan LiteSpeed',
        'nginx'         => 'Server Linux dengan Nginx (VPS / Cloud Instance)',
        'apache'        => 'Server Linux dengan Apache (Shared Hosting / VPS)',
        'microsoft-iis' => 'Windows Server (IIS)',
    ];
    foreach ($aturan as $kunci => $teks) {
        if (stripos($server, $kunci) !== false) {
            return $teks;
        }
    }
    return 'Tidak dapat diprediksi (identitas server disembunyikan)';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['target'] ?? '';
    $host  = bersihkanTarget($input);

    if (!preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $host)) {
        $error = "Masukkan nama domain yang valid, contoh: github.com";
    } else {
        $ip = gethostbyname($host);

        if ($ip === $host) {
            $error = "Domain tidak ditemukan (DNS gagal).";
        } elseif (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $error = "Target di jaringan privat tidak diizinkan.";
        } else {
            [$respon, $info, $err] = ambilRespon("https://$host", 'HEAD');
            if (!$respon || $info['http_code'] == 0 || $info['http_code'] == 405) {
                [$respon, $info, $err] = ambilRespon("https://$host", 'GET');
            }

            if (!$respon) {
                $error = "Gagal menghubungi target: " . $err;
            } else {
                $kode = (int)$info['http_code'];
                $ms   = ($info['connect_time'] > 0 ? $info['connect_time'] : $info['total_time']) * 1000;

                $server = 'Tidak diketahui';
                if (preg_match_all('/^server:\s*(.+)$/im', $respon, $m)) {
                    $server = trim(end($m[1]));
                }

                // Aturan penilaian (rule-based)
                $skor = 100;
                if     ($ms > 400) $skor -= 40;
                elseif ($ms > 200) $skor -= 25;
                elseif ($ms > 100) $skor -= 10;

                if     ($kode >= 500) $skor -= 50;
                elseif ($kode >= 400) $skor -= 30;
                elseif ($kode < 200)  $skor -= 50;

                $skor = max(0, $skor);

                if     ($skor >= 90) $kualitas = 'Excellent';
                elseif ($skor >= 75) $kualitas = 'Good';
                elseif ($skor >= 50) $kualitas = 'Fair';
                else                 $kualitas = 'Poor';

                $hasil = [
                    'host'     => $host,
                    'ip'       => $ip,
                    'kode'     => $kode,
                    'ms'       => $ms,
                    'kualitas' => $kualitas,
                    'skor'     => $skor,
                    'server'   => $server,
                    'hardware' => prediksiHardware($server),
                ];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Network &amp; Server Scanner</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #0b1020;
            color: #e5e7eb;
            margin: 0;
            padding: 50px 16px;
        }
        .wrap { max-width: 640px; margin: 0 auto; }
        h1 { color: #818cf8; font-size: 24px; margin: 0 0 8px; }
        .sub { color: #9ca3af; font-size: 13px; margin-bottom: 22px; }
        .card {
            background: #151b2e;
            border: 1px solid #1f2742;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 18px;
        }
        .baris { display: flex; gap: 10px; }
        input[type=text] {
            flex: 1;
            padding: 11px 12px;
            background: #0f1424;
            border: 1px solid #263052;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
        }
        input[type=text]::placeholder { color: #6b7280; }
        button {
            background: #6366f1;
            color: #fff;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #4f46e5; }
        .judul-hasil { color: #34d399; font-size: 16px; font-weight: bold; margin: 0 0 4px; }
        .meta { color: #9ca3af; font-size: 11px; margin-bottom: 16px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .kotak { background: #0f1424; border: 1px solid #263052; border-radius: 8px; padding: 12px; }
        .kotak small { display: block; color: #9ca3af; font-size: 11px; margin-bottom: 6px; }
        .kotak b { font-size: 18px; }
        .biru { color: #a5b4fc; }
        .kuning { color: #fbbf24; }
        .hijau { color: #34d399; }
        .merah { color: #f87171; }
        .estimasi { margin-top: 12px; font-size: 13px; line-height: 1.7; }
        .estimasi h4 { margin: 0 0 6px; color: #a5b4fc; font-size: 13px; }
        .error { background: #3b1219; color: #fca5a5; border: 1px solid #7f1d1d; border-radius: 8px; padding: 12px; font-size: 14px; }
        @media (max-width: 520px) { .grid { grid-template-columns: 1fr; } .baris { flex-direction: column; } }
    </style>
</head>
<body>
<div class="wrap">
    <h1>AI Network &amp; Server Scanner</h1>
    <div class="sub">Praktikum Jaringan Cerdas Multimedia: Deteksi Jaringan &amp; Hardware Server Target via PHP.</div>

    <div class="card">
        <form method="POST" class="baris">
            <input type="text" name="target" value="<?= htmlspecialchars($input) ?>" placeholder="Contoh: github.com atau google.com" required>
            <button type="submit">Scan Target</button>
        </form>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($hasil): ?>
        <?php
            $warnaKualitas = $hasil['skor'] >= 90 ? 'kuning' : ($hasil['skor'] >= 50 ? 'kuning' : 'merah');
            $warnaSkor     = $hasil['skor'] >= 75 ? 'hijau' : ($hasil['skor'] >= 50 ? 'kuning' : 'merah');
        ?>
        <div class="card">
            <p class="judul-hasil">Hasil Analisis untuk: <?= htmlspecialchars($hasil['host']) ?></p>
            <div class="meta">IP Server: <?= htmlspecialchars($hasil['ip']) ?> | HTTP Status: <?= $hasil['kode'] ?></div>

            <div class="grid">
                <div class="kotak">
                    <small>Latensi Jaringan</small>
                    <b class="biru"><?= number_format($hasil['ms'], 2) ?> ms</b>
                </div>
                <div class="kotak">
                    <small>Kualitas Jaringan (AI)</small>
                    <b class="<?= $warnaKualitas ?>"><?= $hasil['kualitas'] ?></b>
                </div>
                <div class="kotak">
                    <small>Skor Kesehatan</small>
                    <b class="<?= $warnaSkor ?>"><?= $hasil['skor'] ?> / 100</b>
                </div>
            </div>

            <div class="kotak estimasi">
                <h4>Estimasi Server &amp; Hardware (Rule-Based AI):</h4>
                <div><b>Web Server Signature:</b> <?= htmlspecialchars($hasil['server']) ?></div>
                <div><b>Prediksi Kapasitas Hardware:</b> <?= htmlspecialchars($hasil['hardware']) ?></div>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>