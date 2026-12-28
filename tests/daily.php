<?php
require dirname(__DIR__) . '/includes/daily.php';
$dir = sys_get_temp_dir() . '/daily-' . bin2hex(random_bytes(6));
function renderTest(string $time): string
{
    global $dir;
    ob_start();
    daily_render(['daily_data_dir' => $dir], new DateTimeImmutable($time));
    return ob_get_clean();
}
function checkDaily(bool $condition): void
{
    if (!$condition) throw new RuntimeException('Gagal di baris ' . debug_backtrace()[0]['line']);
}
$before = '2025-12-31T16:59:59Z';
checkDaily(renderTest($before) === '');
mkdir("$dir/quran", 0700, true);
mkdir("$dir/hadith", 0700);
$q = "$dir/quran/indonesian_affairs.json";
$h = "$dir/hadith/indonesian.json";
file_put_contents($q, json_encode(['version'=>'v1.0.1', 'rows'=>[
    ['text'=>'A <script>', 'reference'=>'QS. 1:1'],
    ['text'=>'B <script>', 'reference'=>'QS. 1:2']
]]));
$html = renderTest($before);
checkDaily(strpos($html, 'Kementerian Agama RI v1.0.1') !== false);
checkDaily(strpos($html, 'QuranEnc.com') !== false && strpos($html, '&lt;script&gt;') !== false);
checkDaily($html === renderTest('2025-12-31T00:00:00+07:00'));
checkDaily($html !== renderTest('2025-12-31T17:00:00Z'));
file_put_contents($h, json_encode(['rows'=>[['text'=>'Uji', 'explanation'=>'Keterangan']]]));
$html = renderTest($before);
checkDaily(strpos($html, 'HadeethEnc.com') !== false && strpos($html, 'Keterangan') !== false);
unlink($q);
unlink($h);
rmdir("$dir/quran");
rmdir("$dir/hadith");
rmdir($dir);
echo "OK\n";
