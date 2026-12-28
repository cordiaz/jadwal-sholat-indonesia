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
- 🔒 API key aman di server-side (proxy PHP)
- ⚡ Cache lokal daftar kota (tidak membebani rate limit API)

## Example
- https://sholat.cordiaz.com

## Ayat dan hadis harian

PHP menampilkan bacaan lengkap secara gratis dari berkas lokal. Pilihan berganti
pukul 00.00 WIB untuk semua pengunjung. Jika satu berkas tidak tersedia,
bacaan lainnya tetap tampil. Tidak ada permintaan ke penyedia bacaan saat halaman dibuka.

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
