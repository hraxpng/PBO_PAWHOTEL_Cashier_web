/* ============================================
   Check-Out: total nota, metode bayar, kembalian
   ============================================ */

const payForm = document.getElementById('paymentForm');

if (payForm) {
    const bayarInput = document.getElementById('jumlah_bayar');
    const kembalian = document.getElementById('kembalianDisplay');
    const cashBox = document.getElementById('cashBox');
    const manualNote = document.getElementById('manualNote');
    const manualName = document.getElementById('manualName');
    const btnBayar = document.getElementById('btnBayar');
    const items = payForm.querySelectorAll('input[name="trans_ids[]"]');
    let totalTagihan = 0;

    function metodeAktif() {
        return payForm.querySelector('input[name="metode_bayar"]:checked').value;
    }

    // Jumlahkan tagihan hewan yang dicentang
    function hitungTotal() {
        let jumlah = 0;
        totalTagihan = 0;
        items.forEach(cb => {
            cb.closest('.pay-item').classList.toggle('is-on', cb.checked);
            if (cb.checked) {
                jumlah++;
                totalTagihan += parseInt(cb.dataset.total, 10) || 0;
            }
        });
        document.getElementById('totalNota').textContent = formatRupiah(totalTagihan);
        document.getElementById('jumlahHewan').textContent = jumlah;
        hitungKembalian();
    }

    function hitungKembalian() {
        const selisih = (parseInt(bayarInput.value, 10) || 0) - totalTagihan;
        const tunai = metodeAktif() === 'Tunai';
        const cukup = selisih >= 0;

        if (cukup) {
            kembalian.textContent = formatRupiah(selisih);
            kembalian.classList.remove('is-short');
        } else {
            kembalian.textContent = 'Kurang: ' + formatRupiah(Math.abs(selisih));
            kembalian.classList.add('is-short');
        }
        btnBayar.disabled = totalTagihan <= 0 || (tunai && !cukup);
    }

    // Tunai menampilkan uang diterima, transfer dan QRIS dicatat manual
    function gantiMetode() {
        const metode = metodeAktif();
        const tunai = metode === 'Tunai';
        cashBox.hidden = !tunai;
        manualNote.hidden = tunai;
        manualName.textContent = metode;
        bayarInput.required = tunai;
        payForm.querySelectorAll('.method-opt').forEach(l => {
            l.classList.toggle('is-on', l.querySelector('input').checked);
        });
        hitungKembalian();
    }

    items.forEach(cb => cb.addEventListener('change', hitungTotal));
    payForm.querySelectorAll('input[name="metode_bayar"]').forEach(r => r.addEventListener('change', gantiMetode));
    bayarInput.addEventListener('input', hitungKembalian);

    // Tombol nominal cepat
    document.querySelectorAll('[data-cash]').forEach(btn => {
        btn.addEventListener('click', () => {
            bayarInput.value = btn.dataset.cash === 'pas' ? totalTagihan : btn.dataset.cash;
            hitungKembalian();
        });
    });

    hitungTotal();
    gantiMetode();
}
