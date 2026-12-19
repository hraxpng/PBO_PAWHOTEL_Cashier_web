/* ============================================
   Landing page: menu aktif, FAQ, estimasi biaya
   ============================================ */

/* ---------- Menu aktif sesuai bagian yang sedang dilihat ---------- */
const menuLinks = document.querySelectorAll('.nav-links a[href^="#"]');
const sectionMap = new Map();

menuLinks.forEach(link => {
    const section = document.querySelector(link.getAttribute('href'));
    if (section) sectionMap.set(section, link);
    link.addEventListener('click', () => navLinks && navLinks.classList.remove('open'));
});

const sectionObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        menuLinks.forEach(l => l.classList.remove('current'));
        sectionMap.get(entry.target).classList.add('current');
    });
}, { rootMargin: '-45% 0px -50% 0px' });

sectionMap.forEach((link, section) => sectionObserver.observe(section));

/* ---------- Efek geser foto mengikuti kursor ---------- */
const collage = document.querySelector('[data-parallax]');

if (collage && !reduceMotion && window.matchMedia('(hover: hover)').matches) {
    collage.addEventListener('mousemove', e => {
        const rect = collage.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;

        collage.querySelectorAll('[data-depth]').forEach(el => {
            const depth = parseFloat(el.dataset.depth);
            el.style.translate = (x * depth) + 'px ' + (y * depth) + 'px';
        });
    });

    collage.addEventListener('mouseleave', () => {
        collage.querySelectorAll('[data-depth]').forEach(el => { el.style.translate = ''; });
    });
}

/* ---------- FAQ ---------- */
document.querySelectorAll('.faq-item').forEach(item => {
    const answer = item.querySelector('.faq-a');
    const question = item.querySelector('.faq-q');

    // Item yang terbuka dari awal perlu tinggi yang sesuai isi
    if (item.classList.contains('open')) answer.style.maxHeight = answer.scrollHeight + 'px';

    question.addEventListener('click', () => {
        const buka = !item.classList.contains('open');

        document.querySelectorAll('.faq-item.open').forEach(other => {
            other.classList.remove('open');
            other.querySelector('.faq-a').style.maxHeight = null;
            other.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
        });

        if (buka) {
            item.classList.add('open');
            answer.style.maxHeight = answer.scrollHeight + 'px';
            question.setAttribute('aria-expanded', 'true');
        }
    });
});

/* ---------- Estimasi biaya (aturan sama dengan classes/Hewan.php) ---------- */
const estimator = document.getElementById('estimator');

if (estimator) {
    const hargaDasar = parseInt(estimator.dataset.hargaDasar, 10);
    const jenisGroup = document.getElementById('estJenis');
    const weightBox = document.getElementById('estWeight');
    const daysInput = document.getElementById('estDays');
    const serviceSelect = document.getElementById('estService');
    const totalEl = document.getElementById('estTotal');
    const detailEl = document.getElementById('estDetail');

    let jenis = 'Kucing';
    let anjingBerat = false;

    function tarifPerHari() {
        if (jenis === 'Anjing') return hargaDasar + (anjingBerat ? 25000 : 0);
        if (jenis === 'Kelinci') return hargaDasar - 5000;
        return hargaDasar;
    }

    function hitung() {
        const hari = parseInt(daysInput.value, 10);
        const layanan = parseInt(serviceSelect.value, 10) || 0;
        const total = tarifPerHari() * hari + layanan;

        document.getElementById('estDaysLabel').textContent = hari + ' hari';
        totalEl.textContent = formatRupiah(total);
        detailEl.textContent = formatRupiah(tarifPerHari()) + ' x ' + hari + ' hari' +
            (layanan ? ' + layanan ' + formatRupiah(layanan) : '');
    }

    // Pilihan satu-satu pada grup tombol
    function aktifkan(group, target) {
        group.querySelectorAll('.pill').forEach(p => p.classList.toggle('active', p === target));
    }

    jenisGroup.addEventListener('click', e => {
        const btn = e.target.closest('.pill');
        if (!btn) return;
        jenis = btn.dataset.jenis;
        aktifkan(jenisGroup, btn);
        weightBox.classList.toggle('hidden', jenis !== 'Anjing');
        hitung();
    });

    weightBox.addEventListener('click', e => {
        const btn = e.target.closest('.pill');
        if (!btn) return;
        anjingBerat = btn.dataset.berat === 'berat';
        aktifkan(weightBox, btn);
        hitung();
    });

    daysInput.addEventListener('input', hitung);
    serviceSelect.addEventListener('change', hitung);
    hitung();
}
