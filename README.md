# 🕌 Jadwal Sholat Indonesia

Web app sederhana berbasis PHP untuk menampilkan jadwal Imsyak dan waktu 
sholat (Shubuh, Dzuhur, Ashr, Maghrib, Isya, Dhuha, Terbit) untuk seluruh 
514 kabupaten/kota di Indonesia. Data diambil dari API gratis 
[api.co.id](https://api.co.id/api-jadwal-waktu-sholat-imsyak-indonesia/).

Cocok untuk situs masjid, aplikasi Ramadan, atau widget jadwal sholat 
yang ingin dijalankan sendiri di shared hosting (Plesk, cPanel, dll) 
tanpa perlu Node.js atau framework berat.

## Fitur
- 🔍 Pencarian & autocomplete kabupaten/kota
- 📅 Jadwal harian dengan penanda sholat berikutnya
- 🗓️ Tampilan jadwal sebulan penuh
- 📖 Ayat dan hadis harian dari berkas lokal, berganti pukul 00.00 WIB
- 💾 Kota terakhir yang dipilih diingat di browser
- 🔒 API key aman di server-side (proxy PHP)
- ⚡ Cache lokal daftar kota (tidak membebani rate limit API)

## Contoh
- https://sholat.cordiaz.com

## Kebutuhan
- PHP 7.4 atau lebih baru dengan ekstensi cURL dan mbstring
- API key dari [dashboard api.co.id](https://dashboard.api.co.id)
- Folder situs yang dapat ditulis PHP, untuk membuat `cache/`

## Pemasangan
1. Unggah isi repo ini ke folder situs (di Plesk biasanya `httpdocs`).
2. Salin `config.example.php` menjadi `config.php`, lalu isi `api_key`.
3. Untuk menampilkan ayat dan hadis harian, siapkan folder `data/` seperti
   dijelaskan di [bawah](#ayat-dan-hadis-harian). Tanpa folder ini, situs tetap
   berjalan dan kartunya tidak ditampilkan.
4. Buka situs, pilih kota, dan pastikan jadwalnya tampil.

Untuk mencoba di komputer sendiri, jalankan `php -S localhost:8000` dari akar repo.

### Konfigurasi

| Kunci di `config.php` | Kegunaan |
|---|---|
| `api_key` | API key api.co.id (wajib diisi) |
| `api_base` | Alamat dasar API jadwal sholat |
| `cache_dir` | Lokasi cache daftar kabupaten/kota |
| `regencies_cache_ttl` | Umur cache dalam detik (bawaan 7 hari) |
| `default_regency` | Kode wilayah yang dipakai `api/jadwal.php` bila `regency_code` tidak dikirim |
| `app_name` | Nama yang tampil di judul halaman |
| `timezone` | Zona waktu PHP |
| `daily_translation` | Terjemahan ayat harian (opsional) |
| `daily_data_dir` | Lokasi data ayat dan hadis (opsional, bawaan `data/`) |

### Memperbarui situs
`config.php`, `data/`, dan isi `cache/` tidak disimpan di Git. Cadangkan
`config.php` dan `data/` sebelum memperbarui atau memindahkan situs, dan jangan
pernah commit API key. Bila API key terlanjur ter-commit, buat key baru dan
nonaktifkan yang lama, karena key itu tetap ada di riwayat Git.

## Struktur

```text
index.php                  Halaman utama
api/                       Proxy JSON untuk jadwal dan daftar kota
includes/api.php           Pemanggil api.co.id dan cache daftar kota
includes/daily.php         Pemilih dan tampilan ayat/hadis harian
assets/                    CSS dan JavaScript
tools/import-content.php   Pengubah CSV ayat/hadis menjadi JSON
tests/                     Tes bacaan harian dan importir
```

## Ayat dan hadis harian

PHP menampilkan bacaan lengkap secara gratis dari berkas lokal. Pilihan berganti
pukul 00.00 WIB untuk semua pengunjung. Jika satu berkas tidak tersedia,
bacaan lainnya tetap tampil. Tidak ada permintaan ke penyedia bacaan saat halaman dibuka.

> **Batasan saat ini:** CSV asli dari kedua penyedia diawali blok info
> (`#-----`) yang belum dapat dibaca importir. Hapus blok itu dari salinan CSV
> sebelum mengimpor, sehingga baris pertama berisi judul kolom.

Unduh CSV UTF-8 terbaru dari [QuranEnc](https://quranenc.com/en/home)
dan [HadeethEnc](https://hadeethenc.com/en/home#downloads). Periksa versi
dan nama kolom terlebih dahulu. Contoh berikut memakai **nama kolom ilustratif**.
Sesuaikan sisi kanan tanda sama dengan judul kolom asli. Jalankan dari akar repo
dengan PHP 7.3+ dan simpan CSV sumber di luar folder publik.

```sh
php tools/import-content.php indonesian_affairs v1.0.1 /tmp/ayat.csv surah=Surah ayah=Ayah text=Translation
php tools/import-content.php hadith TANGGAL_UNDUH /tmp/hadis.csv text=Hadith explanation=Explanation reference=Source narrator=Narrator
php tests/daily.php
```

Gunakan versi unduhan yang sebenarnya. Untuk CSV bertitik koma, awali perintah
dengan `CSV_DELIMITER=';'`. Sertakan `arabic=NamaKolom` bila tersedia.
Petakan penjelasan, kitab dan perawi jika tersedia, hilangkan argumen kolom
yang tidak tersedia. Importir memeriksa 6.236 ayat dan 114 surah sebelum
mengganti berkas. Sertakan hasil impor di `daily_data_dir` (default `data/`,
diabaikan Git) saat memasang situs. Pastikan PHP dapat membacanya.

`daily_translation` memilih `indonesian_affairs` (Kementerian Agama RI)
atau `indonesian_sabiq` (Sabiq). Periksa [versi QuranEnc](https://quranenc.com/api/v1/translations/list)
setiap memperbarui situs. Pertahankan teks asli, versi dan atribusi sumber.
Laporkan kesalahan kepada penerbit dan tunggu pembaruan resmi.

## Sumber dan lisensi
- Jadwal sholat: [api.co.id](https://api.co.id/api-jadwal-waktu-sholat-imsyak-indonesia/)
- Terjemahan Al-Qur'an: [QuranEnc.com](https://quranenc.com/)
- Hadis: [HadeethEnc.com](https://hadeethenc.com/)

Kode berlisensi [MIT](LICENSE). Teks ayat dan hadis mengikuti ketentuan
penerbitnya: tampilkan tanpa perubahan, sertakan sumber, dan sediakan gratis.
