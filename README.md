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
