# PlayRoom — versi Vercel + Supabase

Paket ini menambahkan versi yang dapat dijalankan di Vercel tanpa MySQL lokal atau server PHP. File permainan dan sumber PHP XAMPP tetap disertakan. Dashboard diarahkan ke halaman HTML dan Vercel Functions yang kompatibel.

## Fitur yang disesuaikan

- `tugas_1/index.html`: daftar aset memakai tabel Supabase; file disimpan di Supabase Storage. Sumber PHP/MySQL asli tetap ada di `tugas_1/index.php`.
- `tugas_2/index.html`: scanner memakai API Vercel, bukan PHP/cURL lokal.
- `tugas_4/index.html`: text-to-speech memakai suara browser; versi Vercel tidak menyimpan MP3. Sumber PHP asli tetap ada.
- `tugas_5/index.html`: salinan HTML dari halaman yang sebelumnya berekstensi PHP dan tidak memerlukan proses PHP.
- Game HTML lainnya tetap sama.

## 1. Siapkan Supabase

1. Buat project di [supabase.com](https://supabase.com/).
2. Buka **SQL Editor**, jalankan isi `supabase/schema.sql`.
3. Buka **Storage** dan buat bucket bernama `asset-files` dengan akses **Public**.
4. Batasi ukuran file bucket sampai 10 MB dan batasi MIME type ke `image/jpeg`, `image/png`, `image/gif`, `image/webp`, `audio/mpeg`, `audio/wav`, dan `audio/ogg`.
5. Dari **Project Settings → API Keys**, catat Project URL, publishable key, dan secret key. Jika dashboard hanya menampilkan key lama, gunakan `anon` sebagai publishable key dan `service_role` sebagai secret key.

API Vercel menyimpan secret key di server. Jangan menambahkannya ke file HTML, GitHub, atau pesan publik. Upload file menggunakan signed upload URL; halaman hanya menerima publishable/anon key.

## 2. Pasang ke Vercel

1. Unggah isi folder ini ke repository GitHub baru, lalu impor repository itu di Vercel. Folder utama repository harus berisi `index.html`, `package.json`, `api/`, dan `lib/`.
2. Di Vercel, buka **Project → Settings → Environment Variables**, lalu tambahkan:
   - `SUPABASE_URL` = Project URL Supabase
   - `SUPABASE_PUBLISHABLE_KEY` = publishable key (atau `SUPABASE_ANON_KEY` untuk key lama)
   - `SUPABASE_SECRET_KEY` = secret key (atau `SUPABASE_SERVICE_ROLE_KEY` untuk key lama)
3. Redeploy project setelah menyimpan environment variables.
4. Buka domain `.vercel.app`; dashboard dapat dibagikan kepada dosen.

## Data lama dari MySQL

Database lokal XAMPP tidak tersalin otomatis ke Supabase. Setelah deploy, unggah kembali aset yang ingin ditampilkan lewat halaman **Manajemen Aset Multimedia**. File yang pernah diunggah tersedia di `tugas_1/uploads/` dalam paket ini; unggah satu per satu agar baris metadata dan file Storage dibuat cocok.

## Catatan

- Tugas 1 menyimpan metadata ke tabel Supabase `public.aset`; file media disimpan di bucket Storage.
- Bucket publik berarti siapa pun yang memiliki URL file dapat melihat/unduh file. Jangan gunakan untuk dokumen pribadi.
- Tugas 4 versi Vercel memakai text-to-speech bawaan browser. Pemutaran butuh browser yang mendukung Speech Synthesis dan volume perangkat aktif.
- Tugas 2 hanya memindai domain publik yang dimasukkan pengguna. Hasil latensi/skor adalah perkiraan rule-based, bukan audit keamanan.
- File `tugas_1/index.php`, `tugas_2/index.php`, `tugas_4/index.php`, dan `tugas_5/index.php` adalah sumber XAMPP lama untuk referensi. Dashboard Vercel memakai file `.html` di sebelahnya.

## Unggah ke GitHub

Unggah seluruh isi folder proyek ini ke repository GitHub, lalu pilih repository tersebut saat membuat project di Vercel. Jangan commit file `.env` atau kredensial Supabase; variabel rahasia diisi di pengaturan project Vercel.
