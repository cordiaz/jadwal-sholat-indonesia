<?php
// Midnight in Jakarta is the same boundary for every visitor.
function daily_pick(string $path, DateTimeImmutable $date): ?array
{
    static $cache = [];
    if (!isset($cache[$path])) {
        $raw = @file_get_contents($path);
        if ($raw === false) return null;
        $cache[$path] = json_decode($raw, true);
    }
    $data = $cache[$path];
    $rows = $data['rows'] ?? [];
    if (!is_array($rows) || !$rows) {
        return null;
    }
    $day = $date->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d');
    $days = (int) (strtotime($day . ' UTC') / 86400);
    $row = $rows[($days % count($rows) + count($rows)) % count($rows)] ?? null;
    if (!is_array($row) || !is_string($row['text'] ?? null) || trim($row['text']) === '') {
        return null;
    }
    $row['version'] = $data['version'] ?? '';
    foreach ($row as $value) {
        if (!is_string($value)) {
            return null;
        }
    }
    return $row;
}

function daily_render(array $config, DateTimeImmutable $date): void
{
    $dir = $config['daily_data_dir'] ?? dirname(__DIR__) . '/data';
    $key = $config['daily_translation'] ?? 'indonesian_affairs';
    $names = ['indonesian_affairs' => 'Kementerian Agama RI', 'indonesian_sabiq' => 'Sabiq'];
    $ayah = isset($names[$key]) ? daily_pick("$dir/quran/$key.json", $date) : null;
    if (empty($ayah['reference']) || empty($ayah['version'])) {
        $ayah = null;
    }
    $hadith = daily_pick("$dir/hadith/indonesian.json", $date);
    if (!$ayah && !$hadith) {
        return;
    }
    $escape = static function ($value) {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };
    ?>
    <section class="card daily-card" aria-label="Bacaan harian">
        <?php foreach (['Ayat' => $ayah, 'Hadist' => $hadith] as $type => $item):
            if (!$item) continue; ?>
            <article>
                <h2><?= $type ?> hari ini</h2>
                <?php if (!empty($item['reference'])): ?>
                    <strong><?= $escape($item['reference']) ?></strong>
                <?php endif; ?>
                <?php if (!empty($item['arabic'])): ?>
                    <p lang="ar" dir="rtl"><?= $escape($item['arabic']) ?></p>
                <?php endif; ?>
                <p><?= $escape($item['text']) ?></p>
                <?php if (!empty($item['explanation'])): ?>
                    <details><summary>Penjelasan</summary><p><?= $escape($item['explanation']) ?></p></details>
                <?php endif; ?>
                <small>
                    <?php if ($type === 'Ayat'): ?>
                        Terjemahan: <?= $names[$key] ?> <?= $escape($item['version']) ?> —
                        Sumber: <a href="https://quranenc.com/">QuranEnc.com</a>
                    <?php else: ?>
                        Sumber: <a href="https://hadeethenc.com/">HadeethEnc.com</a>
                    <?php endif; ?>
                </small>
            </article>
        <?php endforeach; ?>
    </section>
    <?php
}
