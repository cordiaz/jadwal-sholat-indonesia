<?php
require_once __DIR__ . "/includes/daily.php";
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone']);
$appName = htmlspecialchars($config['app_name']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $appName ?></title>
<link rel="stylesheet" href="assets/style.css?v=<?= (int) @filemtime(__DIR__ . '/assets/style.css') ?>">
</head>
<body>

<header class="topbar">
    <h1>🕌 <?= $appName ?></h1>
    <p class="subtitle">Jadwal Imsyak &amp; Waktu Sholat seluruh Indonesia</p>
</header>

<main class="container">

    <section class="card search-card">
        <label for="regencyInput">Pilih Kabupaten/Kota</label>
        <div class="search-box">
            <input type="text" id="regencyInput" placeholder="Ketik nama kota, mis. Jakarta Selatan" autocomplete="off">
            <ul id="regencyResults" class="autocomplete-list hidden"></ul>
        </div>

        <label for="dateInput">Tanggal</label>
        <input type="date" id="dateInput">

        <button id="btnLoad" class="btn-primary">Tampilkan Jadwal</button>
    </section>

    <section id="statusBox" class="card status-card hidden"></section>

    <section id="scheduleCard" class="card schedule-card hidden">
        <div class="schedule-header">
            <h2 id="regencyName">-</h2>
            <span id="gmtBadge" class="badge"></span>
        </div>
        <div id="nextPrayerBox" class="next-prayer"></div>

        <table class="schedule-table">
            <tbody id="scheduleBody">
            <!-- diisi lewat JS -->
            </tbody>
        </table>
    </section>

    <?php daily_render($config, new DateTimeImmutable()); ?>

    <section class="card month-card">
        <h3>Jadwal Sebulan</h3>
        <p class="muted">Lihat jadwal imsyak &amp; sholat untuk 1 bulan penuh dari tanggal yang dipilih di atas.</p>
        <button id="btnMonth" class="btn-secondary">Tampilkan Jadwal Sebulan</button>
        <div class="table-scroll">
            <table id="monthTable" class="schedule-table month-table hidden">
                <thead>
                <tr>
                    <th>Tgl</th><th>Imsyak</th><th>Shubuh</th><th>Terbit</th><th>Dhuha</th>
                    <th>Dzuhur</th><th>Ashr</th><th>Maghrib</th><th>Isya</th>
                </tr>
                </thead>
                <tbody id="monthBody"></tbody>
            </table>
        </div>
    </section>

</main>

<footer class="footer">
    <p>Data jadwal sholat oleh <a href="https://api.co.id" target="_blank" rel="noopener">api.co.id</a></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
