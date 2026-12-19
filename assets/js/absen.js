// Halaman absensi: detail tanggal pada kalender dan tab dari hash URL
const dataEl = document.getElementById('calData');
const dataKalender = dataEl ? JSON.parse(dataEl.textContent) : {};
const judul = document.getElementById('calDetailTitle');
const isi = document.getElementById('calDetailBody');
const warna = { Hadir: 'green', Izin: 'yellow', Sakit: 'pink' };

function tulisTanggal(iso) {
    const d = new Date(iso + 'T00:00:00');
    return d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
}

function tampilkanTanggal(iso) {
    const daftar = dataKalender[iso] || [];
    judul.textContent = tulisTanggal(iso);
    isi.innerHTML = '';

    if (daftar.length === 0) {
        isi.innerHTML = '<p class="empty-note">Belum ada absensi pada tanggal ini.</p>';
        return;
    }

    daftar.forEach(item => {
        const baris = document.createElement('div');
        baris.className = 'cal-person tone-' + warna[item.status];
        const nama = document.createElement('div');
        const strong = document.createElement('strong');
        strong.textContent = item.nama;
        const jam = document.createElement('span');
        jam.textContent = item.masuk + ' - ' + item.pulang;
        nama.append(strong, jam);
        const badge = document.createElement('span');
        badge.className = 'badge tone-' + warna[item.status];
        badge.textContent = item.status;
        baris.append(nama, badge);
        isi.appendChild(baris);
    });
}

document.querySelectorAll('.cal-day[data-date]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.cal-day.is-picked').forEach(el => el.classList.remove('is-picked'));
        btn.classList.add('is-picked');
        tampilkanTanggal(btn.dataset.date);
    });
});

// Buka tab sesuai hash (misalnya absen.php#riwayat setelah filter)
const tabAwal = location.hash.replace('#', '');
if (tabAwal) {
    const tombol = document.querySelector('.tab-btn[data-tab="' + tabAwal + '"]');
    if (tombol) tombol.click();
}

// Pilih hari ini secara otomatis
const hariIni = document.querySelector('.cal-day.is-today');
if (hariIni) hariIni.click();
