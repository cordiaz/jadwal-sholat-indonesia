<?php
/**
 * Konfigurasi aplikasi Jadwal Sholat
 * Ganti 'API_KEY_ANDA_DISINI' dengan API key dari https://dashboard.api.co.id
 */
return [
    'daily_translation' => 'indonesian_affairs',
    'daily_data_dir' => __DIR__ . '/data',
    'api_base'        => 'https://use.api.co.id/regional/indonesia/prayer-times',
    'api_key'         => 'API_KEY_ANDA_DISINI',
    'cache_dir'       => __DIR__ . '/cache',
    'regencies_cache_ttl' => 60 * 60 * 24 * 7, // cache daftar kabupaten/kota 7 hari
    'default_regency' => '3171', // Kota Jakarta Selatan
    'app_name'        => 'Jadwal Sholat Indonesia',
    'timezone'        => 'Asia/Jakarta',
];
