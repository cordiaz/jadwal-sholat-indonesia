#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
mkdir "$work/tools"
cp tools/import-content.php tools/surah-lengths.php "$work/tools/"
cd "$work"
echo '<?php return [];' > config.php
printf '\357\273\277Isi;Keterangan\n"Baris 1\nBaris 2";"Uji; koma"\n' > hadis.csv
CSV_DELIMITER=';' php tools/import-content.php hadith test hadis.csv text=Isi explanation=Keterangan
php -r '
$row = json_decode(file_get_contents("data/hadith/indonesian.json"), true)["rows"][0];
if ($row !== ["text"=>"Baris 1\nBaris 2", "explanation"=>"Uji; koma"]) exit(1);
'
php -r '
$lengths = require "tools/surah-lengths.php";
if (count($lengths) !== 114 || array_sum($lengths) !== 6236) exit(1);
echo "surah,ayat,isi\n";
foreach ($lengths as $i => $n) {
    for ($j = 1; $j <= $n; $j++) echo ($i+1).",$j,Uji\n";
}
' > ayat.csv
import_ayat() {
    php tools/import-content.php indonesian_affairs test "$1" text=isi surah=surah ayah=ayat
}
import_ayat ayat.csv
cp data/quran/indonesian_affairs.json original
for replacement in '1,8' '1,2'; do
    sed "2s/^1,1,/$replacement,/" ayat.csv > invalid.csv
    if import_ayat invalid.csv > log 2>&1; then exit 1; fi
    grep -q 'Nomor ayat tidak valid atau berulang' log
    cmp original data/quran/indonesian_affairs.json
done
echo OK
