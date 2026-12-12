<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemburu Objek - Game AI Vision</title>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.22.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet@2.1.1"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 36px 16px 60px;
            background: #0b1226;
            color: #e5e9f5;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .wrap { max-width: 540px; margin: 0 auto; }
        .kepala { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
        h1 { margin: 0; font-size: 26px; color: #fff; }
        .kepala p { margin: 4px 0 16px; font-size: 13px; color: #9aa6c7; }
        .status {
            display: inline-flex; align-items: center; gap: 6px;
            background: #131c36; border: 1px solid #1f2b4d; border-radius: 20px;
            padding: 6px 12px; font-size: 11px; white-space: nowrap;
        }
        .status i { width: 7px; height: 7px; border-radius: 50%; background: #fbbf24; }
        .status.siap i { background: #34d399; }
        .status.galat i { background: #f87171; }

        .statistik { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 14px; }
        .stat { background: #131c36; border: 1px solid #1f2b4d; border-radius: 8px; padding: 12px; }
        .stat b { display: block; font-size: 17px; color: #fff; }
        .stat small { font-size: 10px; color: #9aa6c7; }

        .kartu { background: #131c36; border: 1px solid #1f2b4d; border-radius: 10px; padding: 16px; margin-bottom: 14px; }
        .kartu h3 { margin: 0 0 12px; font-size: 14px; color: #fff; }

        .hasil.ok { background: #0f3d2e; border-color: #1f6f55; }
        .hasil.gagal { background: #3b1219; border-color: #7f1d1d; }
        .hasil h3 { font-size: 16px; }
        .hasil.ok h3 { color: #34d399; }
        .hasil.gagal h3 { color: #f87171; }
        .hasil p { margin: 0 0 10px; font-size: 12px; color: #c7d2e8; }
        .poin { display: inline-block; background: #fbbf24; color: #3b2a00; font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 20px; margin-bottom: 12px; }
        .baris { margin-bottom: 9px; }
        .teks { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; }
        .jalur { height: 6px; background: rgba(255,255,255,.12); border-radius: 4px; overflow: hidden; }
        .jalur div { height: 100%; background: #34d399; border-radius: 4px; }
        .hasil.gagal .jalur div { background: #f87171; }

        .misi { display: flex; gap: 16px; align-items: center; }
        .bingkai {
            position: relative; flex: none; width: 78px; height: 78px;
            display: flex; align-items: center; justify-content: center;
            font-size: 34px; background: #1b2750; border-radius: 6px;
        }
        .bingkai i { position: absolute; width: 16px; height: 16px; border: 3px solid #6b7bff; }
        .bingkai i:nth-child(1) { top: -3px; left: -3px; border-right: 0; border-bottom: 0; border-top-left-radius: 6px; }
        .bingkai i:nth-child(2) { top: -3px; right: -3px; border-left: 0; border-bottom: 0; border-top-right-radius: 6px; }
        .bingkai i:nth-child(3) { bottom: -3px; left: -3px; border-right: 0; border-top: 0; border-bottom-left-radius: 6px; }
        .bingkai i:nth-child(4) { bottom: -3px; right: -3px; border-left: 0; border-top: 0; border-bottom-right-radius: 6px; }
        .misi small { color: #9aa6c7; font-size: 11px; }
        .misi h2 { margin: 2px 0 4px; font-size: 24px; color: #fff; }
        code { background: #0b1226; padding: 2px 7px; border-radius: 4px; font-size: 11px; color: #c7d2e8; }
        .aksi { margin-top: 10px; display: flex; gap: 8px; }
        .kecil {
            background: #1b2750; color: #e5e9f5; border: 1px solid #2a3a6e;
            border-radius: 6px; padding: 6px 11px; font-size: 11px; cursor: pointer;
        }
        .kecil:hover { background: #24336a; }
        .petunjuk { margin-top: 10px; font-size: 12px; color: #fbbf24; }

        .zona {
            display: block; text-align: center; cursor: pointer;
            background: #1a2547; border: 1px dashed #33467f; border-radius: 8px;
            padding: 26px 14px; margin-bottom: 12px;
        }
        .zona.tarik { border-color: #6b7bff; background: #222f5c; }
        .zona .ikon { font-size: 26px; }
        .zona b { display: block; font-size: 12px; margin: 6px 0 4px; }
        .zona span { font-size: 10px; color: #9aa6c7; }
        .galat { color: #f87171; font-size: 12px; margin: -4px 0 10px; }
        .pratinjau { background: #000; border-radius: 8px; margin-bottom: 12px; text-align: center; }
        .pratinjau img { max-width: 100%; max-height: 240px; display: block; margin: 0 auto; }
        .utama {
            width: 100%; padding: 12px; background: #6b7bff; color: #fff; border: none;
            border-radius: 8px; font-size: 13px; font-weight: bold; cursor: pointer;
        }
        .utama:hover:not(:disabled) { background: #5566f0; }
        .utama:disabled { background: #3a4680; color: #aab4dd; cursor: not-allowed; }

        .item { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-top: 1px solid #1f2b4d; font-size: 12px; }
        .item:first-of-type { border-top: none; }
        .tag { font-size: 10px; font-weight: bold; padding: 3px 9px; border-radius: 4px; }
        .tag.ok { background: #14532d; color: #86efac; }
        .tag.gagal { background: #7f1d1d; color: #fca5a5; }
        .kosong { font-size: 12px; color: #9aa6c7; }
        .reset { background: none; border: none; color: #9aa6c7; font-size: 11px; cursor: pointer; text-decoration: underline; padding: 0; }
        .judulRiwayat { display: flex; justify-content: space-between; align-items: center; }

        @media (max-width: 480px) { .statistik { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="wrap">

    <div class="kepala">
        <div>
            <h1>Pemburu Objek</h1>
            <p>Temukan benda sesuai misi, foto, lalu biarkan AI menilainya.</p>
        </div>
        <span class="status" id="status"><i></i><span id="statusTeks">Memuat model AI...</span></span>
    </div>

    <div class="statistik">
        <div class="stat"><b id="vSkor">0</b><small>Skor</small></div>
        <div class="stat"><b id="vStreak">0</b><small>Berturut-turut (terbaik <span id="vTerbaik">0</span>)</small></div>
        <div class="stat"><b id="vRonde">1</b><small>Ronde</small></div>
        <div class="stat"><b id="vRank">Pemula</b><small>Peringkat</small></div>
    </div>

    <div class="kartu hasil" id="kartuHasil" hidden>
        <h3 id="hasilJudul"></h3>
        <p id="hasilTeks"></p>
        <span class="poin" id="hasilPoin" hidden></span>
        <div id="batang"></div>
    </div>

    <div class="kartu">
        <div class="misi">
            <div class="bingkai"><i></i><i></i><i></i><i></i><span id="misiIkon"></span></div>
            <div>
                <small id="misiRonde"></small>
                <h2 id="misiNama"></h2>
                <small>Kata kunci AI: <code id="misiKunci"></code></small>
                <div class="aksi">
                    <button class="kecil" id="btnPetunjuk" type="button">💡 Petunjuk</button>
                    <button class="kecil" id="btnGanti" type="button">🔄 Ganti misi</button>
                </div>
            </div>
        </div>
        <div class="petunjuk" id="petunjuk" hidden></div>
    </div>

    <div class="kartu">
        <label class="zona" id="zona" for="berkas">
            <div class="ikon">📷</div>
            <b>Pilih, seret, atau tempel foto objek</b>
            <span>JPG, PNG, atau WebP (maks. 10 MB). Di HP, kamera bisa langsung dibuka.</span>
        </label>
        <input type="file" id="berkas" accept="image/jpeg,image/png,image/webp" hidden>
        <div class="galat" id="pesanZona"></div>
        <div class="pratinjau" id="kotakPratinjau" hidden><img id="pratinjau" alt="Foto objek"></div>
        <button class="utama" id="periksa" type="button" disabled>Periksa dengan AI</button>
    </div>

    <div class="kartu">
        <div class="judulRiwayat">
            <h3>Riwayat terakhir</h3>
            <button class="reset" id="btnReset" type="button">Reset skor</button>
        </div>
        <div id="riwayat"></div>
    </div>

</div>

<script>
    const MISI = [
        { nama: 'Kacamata Hitam', ikon: '🕶️', kunci: ['sunglass'], tampil: 'sunglasses', petunjuk: 'Cari kacamata berlensa gelap, letakkan di latar polos yang terang.' },
        { nama: 'Mobil', ikon: '🏎️', kunci: ['sports car', 'racer', 'convertible', 'limousine', 'minivan', 'jeep', 'taxi', 'beach wagon', 'pickup'], tampil: 'sports car', petunjuk: 'Foto mobil dari samping supaya seluruh bodinya terlihat.' },
        { nama: 'Cangkir', ikon: '☕', kunci: ['coffee mug', 'cup', 'espresso'], tampil: 'coffee mug', petunjuk: 'Foto cangkir atau mug dari atas atau dari samping.' },
        { nama: 'Laptop', ikon: '💻', kunci: ['laptop', 'notebook'], tampil: 'laptop', petunjuk: 'Buka laptopnya dan foto dari depan agar layar dan keyboard terlihat.' },
        { nama: 'Botol Minum', ikon: '🧴', kunci: ['water bottle', 'pop bottle', 'water jug', 'beer bottle', 'wine bottle'], tampil: 'water bottle', petunjuk: 'Berdirikan botol dan foto seluruh badannya.' },
        { nama: 'Kursi', ikon: '🪑', kunci: ['chair', 'throne'], tampil: 'chair', petunjuk: 'Foto kursi dari samping dengan latar yang tidak ramai.' },
        { nama: 'Jam', ikon: '⌚', kunci: ['watch', 'clock'], tampil: 'watch', petunjuk: 'Foto jam tangan atau jam dinding sedekat mungkin.' },
        { nama: 'Payung', ikon: '☂️', kunci: ['umbrella'], tampil: 'umbrella', petunjuk: 'Buka payungnya lalu foto dari depan.' },
        { nama: 'Ransel', ikon: '🎒', kunci: ['backpack'], tampil: 'backpack', petunjuk: 'Letakkan ransel di lantai dan foto dari depan.' },
        { nama: 'Pisang', ikon: '🍌', kunci: ['banana'], tampil: 'banana', petunjuk: 'Foto satu atau sesisir pisang di permukaan polos.' },
        { nama: 'Papan Ketik', ikon: '⌨️', kunci: ['keyboard'], tampil: 'computer keyboard', petunjuk: 'Foto keyboard dari atas agar tombolnya jelas.' },
        { nama: 'Kucing', ikon: '🐱', kunci: ['tabby', 'tiger cat', 'persian cat', 'siamese cat', 'egyptian cat'], tampil: 'tabby', petunjuk: 'Foto kucing dari depan dengan pencahayaan cukup.' }
    ];

    const KUNCI_SIMPAN = 'pemburu_objek_v1';
    const AWAL = { skor: 0, streak: 0, terbaik: 0, ronde: 1, misi: 0, riwayat: [] };
    let s = Object.assign({}, AWAL);
    try {
        const t = JSON.parse(localStorage.getItem(KUNCI_SIMPAN));
        if (t) s = Object.assign({}, AWAL, t);
    } catch (e) {}
    if (!MISI[s.misi]) s.misi = 0;

    let model = null, gambarSiap = false, sibuk = false, urlLama = null;
    const $ = id => document.getElementById(id);

    function simpan() {
        try { localStorage.setItem(KUNCI_SIMPAN, JSON.stringify(s)); } catch (e) {}
    }

    function peringkat() {
        if (s.skor >= 600) return 'Legenda';
        if (s.skor >= 300) return 'Ahli';
        if (s.skor >= 150) return 'Pemburu';
        if (s.skor >= 50)  return 'Pencari';
        return 'Pemula';
    }

    function render() {
        const m = MISI[s.misi];
        $('vSkor').textContent = s.skor;
        $('vStreak').textContent = s.streak;
        $('vTerbaik').textContent = s.terbaik;
        $('vRonde').textContent = s.ronde;
        $('vRank').textContent = peringkat();
        $('misiRonde').textContent = 'Misi ronde ' + s.ronde;
        $('misiNama').textContent = m.nama;
        $('misiIkon').textContent = m.ikon;
        $('misiKunci').textContent = m.tampil;
        $('petunjuk').hidden = true;

        const box = $('riwayat');
        box.innerHTML = '';
        if (s.riwayat.length === 0) {
            const k = document.createElement('div');
            k.className = 'kosong';
            k.textContent = 'Belum ada riwayat. Mulai berburu!';
            box.appendChild(k);
        }
        s.riwayat.slice(0, 5).forEach(r => {
            const baris = document.createElement('div');
            baris.className = 'item';
            const kiri = document.createElement('span');
            kiri.textContent = r.nama + ' (' + r.persen + '%)';
            const tag = document.createElement('span');
            tag.className = 'tag ' + (r.ok ? 'ok' : 'gagal');
            tag.textContent = r.ok ? 'Berhasil' : 'Melesat';
            baris.append(kiri, tag);
            box.appendChild(baris);
        });
        perbaruiTombol();
    }

    function perbaruiTombol() {
        $('periksa').disabled = !(model && gambarSiap && !sibuk);
    }

    function misiBaru() {
        let b;
        do { b = Math.floor(Math.random() * MISI.length); } while (b === s.misi && MISI.length > 1);
        s.misi = b;
    }

    function kosongkan() {
        const img = $('pratinjau');
        img.removeAttribute('src');
        $('kotakPratinjau').hidden = true;
        $('berkas').value = '';
        if (urlLama) { URL.revokeObjectURL(urlLama); urlLama = null; }
        gambarSiap = false;
    }

    function ambilBerkas(f) {
        $('pesanZona').textContent = '';
        if (!f) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) {
            $('pesanZona').textContent = 'Format harus JPG, PNG, atau WebP.';
            return;
        }
        if (f.size > 10 * 1024 * 1024) {
            $('pesanZona').textContent = 'Ukuran file maksimal 10 MB.';
            return;
        }
        if (urlLama) URL.revokeObjectURL(urlLama);
        urlLama = URL.createObjectURL(f);
        gambarSiap = false;
        const img = $('pratinjau');
        img.onload = () => {
            gambarSiap = true;
            $('kotakPratinjau').hidden = false;
            perbaruiTombol();
        };
        img.src = urlLama;
    }

    function tampilBatang(hasil) {
        const w = $('batang');
        w.innerHTML = '';
        hasil.slice(0, 3).forEach(h => {
            const p = Math.round(h.probability * 100);
            const baris = document.createElement('div');
            baris.className = 'baris';
            const teks = document.createElement('div');
            teks.className = 'teks';
            const a = document.createElement('span');
            a.textContent = h.className;
            const b = document.createElement('span');
            b.textContent = p + '%';
            teks.append(a, b);
            const jalur = document.createElement('div');
            jalur.className = 'jalur';
            const isi = document.createElement('div');
            isi.style.width = p + '%';
            jalur.appendChild(isi);
            baris.append(teks, jalur);
            w.appendChild(baris);
        });
    }

    async function periksa() {
        if (!model || !gambarSiap || sibuk) return;
        sibuk = true;
        $('periksa').disabled = true;
        $('periksa').textContent = 'AI sedang menilai...';

        let hasil;
        try {
            hasil = await model.classify($('pratinjau'), 5);
        } catch (e) {
            $('pesanZona').textContent = 'AI gagal membaca gambar ini. Coba foto lain.';
            sibuk = false;
            $('periksa').textContent = 'Periksa dengan AI';
            perbaruiTombol();
            return;
        }

        const m = MISI[s.misi];
        const cocokan = h => m.kunci.some(k => h.className.toLowerCase().includes(k));
        const terdekat = hasil.find(cocokan);
        const menang = terdekat && terdekat.probability >= 0.10;
        const persen = terdekat ? Math.round(terdekat.probability * 100) : 0;

        const kartu = $('kartuHasil');
        kartu.hidden = false;
        tampilBatang(hasil);

        if (menang) {
            const poin = Math.max(1, Math.round(terdekat.probability * 20));
            s.skor += poin;
            s.streak += 1;
            s.terbaik = Math.max(s.terbaik, s.streak);
            s.ronde += 1;
            s.riwayat.unshift({ nama: m.nama, ok: true, persen: persen });
            kartu.className = 'kartu hasil ok';
            $('hasilJudul').textContent = 'Berhasil!';
            $('hasilTeks').textContent = 'AI mendeteksi ' + m.nama + ' dengan keyakinan ' + persen + '%.';
            $('hasilPoin').textContent = '+' + poin + ' poin';
            $('hasilPoin').hidden = false;
            misiBaru();
        } else {
            s.streak = 0;
            s.riwayat.unshift({ nama: m.nama, ok: false, persen: persen });
            kartu.className = 'kartu hasil gagal';
            $('hasilJudul').textContent = 'Melesat!';
            $('hasilTeks').textContent = 'AI belum menemukan ' + m.nama + ' di fotomu. Tebakan terkuat: '
                + hasil[0].className.split(',')[0] + ' (' + Math.round(hasil[0].probability * 100) + '%). Coba foto dari sudut lain.';
            $('hasilPoin').hidden = true;
        }

        s.riwayat = s.riwayat.slice(0, 20);
        simpan();
        kosongkan();
        sibuk = false;
        $('periksa').textContent = 'Periksa dengan AI';
        render();
    }

    // Kontrol
    $('berkas').addEventListener('change', e => ambilBerkas(e.target.files[0]));
    $('periksa').addEventListener('click', periksa);
    $('btnPetunjuk').addEventListener('click', () => {
        $('petunjuk').textContent = '💡 ' + MISI[s.misi].petunjuk;
        $('petunjuk').hidden = false;
    });
    $('btnGanti').addEventListener('click', () => {
        misiBaru();
        simpan();
        kosongkan();
        render();
    });
    $('btnReset').addEventListener('click', () => {
        if (!confirm('Reset semua skor dan riwayat?')) return;
        s = Object.assign({}, AWAL, { riwayat: [] });
        simpan();
        kosongkan();
        $('kartuHasil').hidden = true;
        render();
    });

    // Seret & tempel foto
    const zona = $('zona');
    ['dragenter', 'dragover'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.add('tarik'); }));
    ['dragleave', 'drop'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.remove('tarik'); }));
    zona.addEventListener('drop', e => ambilBerkas(e.dataTransfer.files[0]));
    document.addEventListener('paste', e => {
        const item = Array.from(e.clipboardData.items).find(i => i.type.startsWith('image/'));
        if (item) ambilBerkas(item.getAsFile());
    });

    // Muat model AI
    (async () => {
        try {
            await tf.ready();
            model = await mobilenet.load();
            $('status').className = 'status siap';
            $('statusTeks').textContent = 'Model AI siap';
        } catch (e) {
            $('status').className = 'status galat';
            $('statusTeks').textContent = 'Model gagal dimuat (cek internet)';
        }
        perbaruiTombol();
    })();

    render();
</script>
</body>
</html>