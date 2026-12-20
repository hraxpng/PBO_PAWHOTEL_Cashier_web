/* ============================================
   Check-In: kalkulator tarif otomatis
   Aturan sama dengan hitungBiaya() di classes/Hewan.php
   ============================================ */

const form = document.getElementById('checkinForm');
const hargaDasar = parseInt(form.dataset.hargaDasar, 10);

const petSelect = document.getElementById('pet_select');
const cageSelect = document.getElementById('cage_select');
const serviceSelect = document.getElementById('service_select');
const masukInput = document.getElementById('tanggal_masuk');
const keluarInput = document.getElementById('tanggal_keluar');
const petInfo = document.getElementById('petInfoCard');

// Aturan tarif per hari sesuai jenis hewan
function tarifPerHari(jenis, berat) {
    if (jenis === 'Anjing') return hargaDasar + (berat > 10 ? 25000 : 0);
    if (jenis === 'Kelinci') return Math.max(0, hargaDasar - 5000);
    return hargaDasar;
}

function teksAturan(jenis, berat) {
    if (jenis === 'Kucing') return 'Tarif dasar normal ' + formatRupiah(hargaDasar) + ' / hari';
    if (jenis === 'Anjing') {
        return berat > 10
            ? 'Anjing > 10 kg (+Rp 25.000/hari) = ' + formatRupiah(tarifPerHari(jenis, berat)) + ' / hari'
            : 'Anjing standar = ' + formatRupiah(hargaDasar) + ' / hari';
    }
    return 'Diskon kelinci (-Rp 5.000/hari) = ' + formatRupiah(tarifPerHari(jenis, berat)) + ' / hari';
}

function hitungTarif() {
    const pet = petSelect.options[petSelect.selectedIndex];
    const layanan = serviceSelect.options[serviceSelect.selectedIndex];

    let hari = Math.round((new Date(keluarInput.value) - new Date(masukInput.value)) / 86400000);
    if (isNaN(hari) || hari < 1) hari = 1;

    let tarif = hargaDasar;
    if (pet && pet.value) {
        tarif = tarifPerHari(pet.dataset.jenis, parseFloat(pet.dataset.berat));
    }

    const biayaKamar = tarif * hari;
    const biayaLayanan = layanan && layanan.value ? parseInt(layanan.dataset.harga, 10) : 0;

    document.getElementById('calcDays').textContent = hari + ' Hari';
    document.getElementById('calcRatePerDay').textContent = formatRupiah(tarif);
    document.getElementById('calcRoomSubtotal').textContent = formatRupiah(biayaKamar);
    document.getElementById('calcServiceFee').textContent = formatRupiah(biayaLayanan);
    document.getElementById('calcGrandTotal').textContent = formatRupiah(biayaKamar + biayaLayanan);
}

function pilihHewan() {
    const pet = petSelect.options[petSelect.selectedIndex];

    if (!pet.value) {
        petInfo.classList.remove('is-visible');
        hitungTarif();
        return;
    }

    const { jenis, ras, umur, pemilik } = pet.dataset;
    const berat = parseFloat(pet.dataset.berat);

    petInfo.classList.add('is-visible');
    petInfo.className = 'pet-info is-visible tone-' + pet.dataset.tone;
    document.getElementById('infoPetName').textContent = pet.dataset.nama;
    document.getElementById('infoPetSpecies').textContent = jenis + ' (' + ras + ') • Umur ' + umur + ' thn • ' + berat + ' kg';
    document.getElementById('infoPetOwner').textContent = 'Pemilik: ' + pemilik;
    document.getElementById('infoRuleText').textContent = teksAturan(jenis, berat);

    // Hanya tampilkan kandang yang sesuai jenis hewan
    Array.from(cageSelect.options).forEach(opt => {
        if (!opt.value) return;
        const cocok = opt.dataset.jenis === jenis;
        opt.hidden = !cocok;
        opt.disabled = !cocok;
    });

    const dipilih = cageSelect.options[cageSelect.selectedIndex];
    if (dipilih && dipilih.value && dipilih.dataset.jenis !== jenis) cageSelect.value = '';

    hitungTarif();
}

petSelect.addEventListener('change', pilihHewan);
serviceSelect.addEventListener('change', hitungTarif);
masukInput.addEventListener('change', hitungTarif);
keluarInput.addEventListener('change', hitungTarif);

hitungTarif();
