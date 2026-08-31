<?php
/**
 * Helper untuk memanggil API api.co.id
 */

function apico_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config.php';
    }
    return $config;
}

/**
 * Panggil endpoint API co.id (GET) dengan header x-api-co-id
 *
 * @param string $path  Path tambahan setelah base URL (boleh kosong '')
 * @param array  $query Query string parameters
 * @return array Hasil decode JSON, atau array error dengan format sama
 */
function apico_get(string $path, array $query = []): array
{
    $config = apico_config();
    $url = rtrim($config['api_base'], '/') . $path;
    if (!empty($query)) {
        $url .= '?' . http_build_query($query);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'x-api-co-id: ' . $config['api_key'],
            'Accept: application/json',
        ],
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        return [
            'is_success' => false,
            'message'    => 'Koneksi ke API gagal: ' . $curlErr,
            'data'       => null,
        ];
    }

    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'is_success' => false,
            'message'    => 'Respons API tidak valid (HTTP ' . $httpCode . ')',
            'data'       => null,
        ];
    }

    return $data;
}

/**
 * Ambil SELURUH daftar kabupaten/kota (looping semua halaman) dan simpan ke cache lokal.
 * Menghindari perlu manggil API berkali-kali setiap kali user buka aplikasi.
 */
function apico_get_all_regencies(): array
{
    $config = apico_config();
    $cacheFile = rtrim($config['cache_dir'], '/') . '/regencies.json';

    if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $config['regencies_cache_ttl'])) {
        $cached = json_decode(file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }
    }

    $all = [];
    $page = 1;
    $totalPage = 1;

    do {
        $result = apico_get('/regencies', ['page' => $page]);
        if (empty($result['is_success']) || !is_array($result['data'])) {
            break;
        }
        $all = array_merge($all, $result['data']);
        $totalPage = $result['paging']['total_page'] ?? 1;
        $page++;
    } while ($page <= $totalPage);

    if (!empty($all)) {
        if (!is_dir($config['cache_dir'])) {
            @mkdir($config['cache_dir'], 0775, true);
        }
        @file_put_contents($cacheFile, json_encode($all));
    } elseif (is_file($cacheFile)) {
        // API sedang error, fallback ke cache lama walau sudah kadaluarsa
        $cached = json_decode(file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    return $all;
}
