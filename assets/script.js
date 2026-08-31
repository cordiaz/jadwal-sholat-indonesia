(function () {
    "use strict";

    const els = {
        regencyInput: document.getElementById('regencyInput'),
        regencyResults: document.getElementById('regencyResults'),
        dateInput: document.getElementById('dateInput'),
        btnLoad: document.getElementById('btnLoad'),
        btnMonth: document.getElementById('btnMonth'),
        statusBox: document.getElementById('statusBox'),
        scheduleCard: document.getElementById('scheduleCard'),
        regencyName: document.getElementById('regencyName'),
        gmtBadge: document.getElementById('gmtBadge'),
        nextPrayerBox: document.getElementById('nextPrayerBox'),
        scheduleBody: document.getElementById('scheduleBody'),
        monthTable: document.getElementById('monthTable'),
        monthBody: document.getElementById('monthBody'),
    };

    const PRAYER_LABELS = [
        ['imsyak', 'Imsyak'],
        ['shubuh', 'Shubuh'],
        ['terbit', 'Terbit'],
        ['dhuha', 'Dhuha'],
        ['dzuhur', 'Dzuhur'],
        ['ashr', 'Ashr'],
        ['maghrib', 'Maghrib'],
        ['isya', 'Isya'],
    ];

    // Waktu wajib dipakai untuk hitung "sholat berikutnya"
    const MAIN_PRAYERS = ['shubuh', 'dzuhur', 'ashr', 'maghrib', 'isya'];

    let selectedRegency = JSON.parse(localStorage.getItem('selectedRegency') || 'null');
    let searchTimer = null;
    let activeIndex = -1;

    function todayStr() {
        const d = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }

    function init() {
        els.dateInput.value = todayStr();

        if (selectedRegency) {
            els.regencyInput.value = selectedRegency.name;
            loadSchedule();
        }

        els.regencyInput.addEventListener('input', onRegencyInput);
        els.regencyInput.addEventListener('keydown', onRegencyKeydown);
        document.addEventListener('click', (e) => {
            if (!els.regencyResults.contains(e.target) && e.target !== els.regencyInput) {
                hideResults();
            }
        });
        els.btnLoad.addEventListener('click', loadSchedule);
        els.btnMonth.addEventListener('click', loadMonth);
    }

    function onRegencyInput() {
        const q = els.regencyInput.value.trim();
        clearTimeout(searchTimer);
        if (q.length < 2) {
            hideResults();
            return;
        }
        searchTimer = setTimeout(() => searchRegency(q), 300);
    }

    function onRegencyKeydown(e) {
        const items = els.regencyResults.querySelectorAll('li');
        if (!items.length || els.regencyResults.classList.contains('hidden')) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = Math.min(activeIndex + 1, items.length - 1);
            highlightActive(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = Math.max(activeIndex - 1, 0);
            highlightActive(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIndex >= 0 && items[activeIndex]) {
                items[activeIndex].click();
            }
        } else if (e.key === 'Escape') {
            hideResults();
        }
    }

    function highlightActive(items) {
        items.forEach((li, i) => li.classList.toggle('active', i === activeIndex));
        if (items[activeIndex]) items[activeIndex].scrollIntoView({ block: 'nearest' });
    }

    async function searchRegency(q) {
        try {
            const res = await fetch(`api/regencies.php?q=${encodeURIComponent(q)}`);
            const json = await res.json();
            renderResults(json.data || []);
        } catch (err) {
            hideResults();
        }
    }

    function renderResults(list) {
        activeIndex = -1;
        if (!list.length) {
            hideResults();
            return;
        }
        els.regencyResults.innerHTML = '';
        list.forEach((item) => {
            const li = document.createElement('li');
            li.textContent = toTitleCase(item.name);
            li.addEventListener('click', () => {
                selectedRegency = item;
                localStorage.setItem('selectedRegency', JSON.stringify(item));
                els.regencyInput.value = toTitleCase(item.name);
                hideResults();
                loadSchedule();
            });
            els.regencyResults.appendChild(li);
        });
        els.regencyResults.classList.remove('hidden');
    }

    function hideResults() {
        els.regencyResults.classList.add('hidden');
        els.regencyResults.innerHTML = '';
    }

    function toTitleCase(str) {
        return str.replace(/\w\S*/g, (t) => t.charAt(0) + t.substr(1).toLowerCase());
    }

    function showStatus(message, isError) {
        els.statusBox.textContent = message;
        els.statusBox.classList.remove('hidden');
        els.statusBox.classList.toggle('error', !!isError);
    }

    function hideStatus() {
        els.statusBox.classList.add('hidden');
    }

    async function loadSchedule() {
        if (!selectedRegency) {
            showStatus('Silakan pilih kabupaten/kota terlebih dahulu.', true);
            return;
        }
        const date = els.dateInput.value || todayStr();

        showStatus('Memuat jadwal sholat...');
        els.scheduleCard.classList.add('hidden');

        try {
            const url = `api/jadwal.php?regency_code=${selectedRegency.code}&start_date=${date}&end_date=${date}`;
            const res = await fetch(url);
            const json = await res.json();

            if (!json.is_success || !json.data || !json.data.length) {
                showStatus(json.message || 'Jadwal tidak ditemukan untuk tanggal ini.', true);
                return;
            }

            hideStatus();
            renderSchedule(json.data[0]);
        } catch (err) {
            showStatus('Gagal memuat data. Periksa koneksi Anda.', true);
        }
    }

    function renderSchedule(day) {
        els.regencyName.textContent = toTitleCase(day.regency_name);
        els.gmtBadge.textContent = `GMT+${day.gmt}`;
        els.scheduleBody.innerHTML = '';

        const now = new Date();
        const isToday = day.date === todayStr();
        let nextPrayerInfo = null;

        PRAYER_LABELS.forEach(([key, label]) => {
            const tr = document.createElement('tr');
            const isMain = MAIN_PRAYERS.includes(key);

            if (isToday && isMain && !nextPrayerInfo) {
                const [h, m] = day[key].split(':').map(Number);
                const prayerTime = new Date();
                prayerTime.setHours(h, m, 0, 0);
                if (prayerTime > now) {
                    nextPrayerInfo = { label, time: day[key] };
                    tr.classList.add('current-prayer');
                }
            }

            tr.innerHTML = `<td>${label}</td><td class="time">${day[key]}</td>`;
            els.scheduleBody.appendChild(tr);
        });

        if (nextPrayerInfo) {
            els.nextPrayerBox.innerHTML = `Sholat berikutnya: <b>${nextPrayerInfo.label} — ${nextPrayerInfo.time}</b>`;
            els.nextPrayerBox.classList.remove('hidden');
        } else if (isToday) {
            els.nextPrayerBox.innerHTML = `Semua waktu sholat wajib hari ini sudah lewat. Sampai jumpa besok 🌙`;
            els.nextPrayerBox.classList.remove('hidden');
        } else {
            els.nextPrayerBox.classList.add('hidden');
        }

        els.scheduleCard.classList.remove('hidden');
    }

    async function loadMonth() {
        if (!selectedRegency) {
            showStatus('Silakan pilih kabupaten/kota terlebih dahulu.', true);
            return;
        }
        const baseDate = els.dateInput.value || todayStr();
        const [y, m] = baseDate.split('-').map(Number);
        const start = `${y}-${String(m).padStart(2, '0')}-01`;
        const lastDay = new Date(y, m, 0).getDate();
        const end = `${y}-${String(m).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

        showStatus('Memuat jadwal sebulan...');
        els.monthTable.classList.add('hidden');

        try {
            const url = `api/jadwal.php?regency_code=${selectedRegency.code}&start_date=${start}&end_date=${end}`;
            const res = await fetch(url);
            const json = await res.json();

            if (!json.is_success || !json.data || !json.data.length) {
                showStatus(json.message || 'Jadwal bulan ini tidak ditemukan.', true);
                return;
            }

            hideStatus();
            renderMonth(json.data);
        } catch (err) {
            showStatus('Gagal memuat jadwal bulan ini.', true);
        }
    }

    function renderMonth(days) {
        els.monthBody.innerHTML = '';
        days.forEach((d) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${d.day}</td>
                <td>${d.imsyak}</td><td>${d.shubuh}</td><td>${d.terbit}</td><td>${d.dhuha}</td>
                <td>${d.dzuhur}</td><td>${d.ashr}</td><td>${d.maghrib}</td><td>${d.isya}</td>`;
            els.monthBody.appendChild(tr);
        });
        els.monthTable.classList.remove('hidden');
    }

    init();
})();
