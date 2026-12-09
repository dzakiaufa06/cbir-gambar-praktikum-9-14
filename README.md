# CBIR Gambar - Praktikum Pertemuan 9-14

Aplikasi Laravel 12 untuk mengelola koleksi gambar dan mencari gambar serupa berdasarkan histogram warna HSV 512 bin. Flask/OpenCV menghitung fitur; Laravel menyimpan metadata, file gambar, dan fitur JSON, lalu mengurutkan hasil memakai cosine similarity.

Repository: https://github.com/dzakiaufa06/cbir-gambar-praktikum-9-14

## Isi folder

- `app/`, `routes/`, `resources/views/`, `database/migrations/`: aplikasi Laravel.
- `python-cbir/`: Flask API, fungsi ekstraksi, skrip praktikum, dan dataset 12 gambar.
- `storage/app/public/images/`: salinan 12 gambar yang dipakai aplikasi.
- `database/db_cbir.sql`: dump MySQL hasil praktikum; `php artisan migrate --seed` juga membuat skema dan mengisi dataset.

## Menjalankan di Windows + XAMPP

1. Jalankan Apache dan MySQL dari XAMPP, lalu buat database `db_cbir` di phpMyAdmin. Untuk database baru, pilih salah satu: impor `database/db_cbir.sql`, atau jalankan migrasi dan seeder pada langkah 4.
2. Terminal pertama:

   ```powershell
   cd python-cbir
   py -m venv .venv
   .\.venv\Scripts\Activate.ps1
   pip install -r requirements.txt
   python app.py
   ```

3. Terminal kedua, dari folder utama proyek:

   ```powershell
   Copy-Item .env.example .env
   composer install
   php artisan key:generate
   ```

   Pastikan `.env` memakai `DB_CONNECTION=mysql`, `DB_DATABASE=db_cbir`, `DB_USERNAME=root`, dan password MySQL XAMPP Anda.
   Jika lingkungan mengizinkan symbolic link, `php artisan storage:link` boleh dijalankan. Aplikasi juga menyediakan rute fallback gambar untuk Windows yang memblokir link tersebut.
4. Jika memilih migrasi dan seeder, jalankan `php artisan migrate --seed`. Jika mengimpor dump SQL, tabel `images` dan 12 datanya sudah tersedia.
5. Jalankan `php artisan serve`, buka alamat yang ditampilkan (umumnya `http://127.0.0.1:8000`), lalu pilih Daftar Gambar atau Cari Gambar.

## Uji Python

Di terminal yang mengaktifkan `.venv`:

```powershell
python test_fitur.py
python bandingkan.py
```

`GET /` menjadi pemeriksaan kesehatan API. `POST /extract` menerima multipart/form-data dengan nama field `image`; file wajib JPG/JPEG/PNG dan maksimal 2 MB. API menolak permintaan tanpa file atau dengan isi file yang bukan gambar.

## Catatan fitur

- Histogram memakai ruang HSV, 8 bin untuk setiap kanal (8 x 8 x 8 = 512), lalu dinormalisasi agar jumlah semua nilainya 1.
- Gambar query hanya dikirim sementara ke Python dan tidak disimpan. Fitur gambar koleksi disimpan di kolom JSON `images.features`.
- Pencarian mengurutkan 10 skor tertinggi. Label: >= 95% Hampir identik, >= 80% Sangat mirip, >= 50% Cukup mirip, selain itu Kurang mirip.
- Dataset demonstrasi dibuat dengan `node tools/generate_dataset.mjs`: 4 kategori x 3 gambar, ditambah 4 gambar query.

