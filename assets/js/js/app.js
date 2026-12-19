/* ============================================
   PawHotel & Salon - Script Umum
   ============================================ */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Format angka ke Rupiah (dipakai juga oleh checkin.js dan checkout.js) */
function formatRupiah(number) {
    return 'Rp ' + Math.round(number).toLocaleString('id-ID');
}

/* ---------- Navbar ---------- */
const navbar = document.getElementById('navbar');
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');

if (navbar) {
    const updateNavbar = () => navbar.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();
}

if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
}

// Dropdown menu: dibuka lewat klik (layar kecil), hover diatur di CSS
document.querySelectorAll('.nav-item > .nav-link').forEach(btn => {
    btn.addEventListener('click', e => {
        e.stopPropagation();
        const item = btn.parentElement;
        document.querySelectorAll('.nav-item.open').forEach(other => {
            if (other !== item) other.classList.remove('open');
        });
        item.classList.toggle('open');
    });
});

document.addEventListener('click', () => {
    document.querySelectorAll('.nav-item.open').forEach(item => item.classList.remove('open'));
});

/* ---------- Animasi muncul saat scroll ---------- */
function setCounterValue(el, value) {
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    el.textContent = prefix + Math.round(value).toLocaleString('id-ID') + suffix;
}

function animateCounter(el) {
    const target = parseFloat(el.dataset.target) || 0;
    const duration = 1600;
    const start = performance.now();

    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        setCounterValue(el, eased * target);
        if (progress < 1) requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
}

// Isi bar, donut, dan split bar setelah elemennya terlihat
function playGraphics(scope) {
    scope.querySelectorAll('[data-width]').forEach(el => {
        el.style.width = el.dataset.width + '%';
    });
    scope.querySelectorAll('[data-dash]').forEach(el => {
        el.style.strokeDasharray = el.dataset.dash;
    });
}

if (!reduceMotion) {
    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const siblings = el.parentElement.querySelectorAll('.fade-up:not(.visible)');
            const index = Array.from(siblings).indexOf(el);
            setTimeout(() => {
                el.classList.add('visible');
                playGraphics(el);
                // Setelah selesai muncul, kembalikan transisi bawaan elemen (efek hover)
                setTimeout(() => el.classList.remove('fade-up', 'visible'), 800);
            }, Math.max(0, index) * 90);
            revealObserver.unobserve(el);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    document.querySelectorAll('.fade-up').forEach(el => revealObserver.observe(el));

    const counterObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            animateCounter(entry.target);
            counterObserver.unobserve(entry.target);
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));
} else {
    document.querySelectorAll('.fade-up').forEach(el => el.classList.add('visible'));
    document.querySelectorAll('[data-target]').forEach(el => setCounterValue(el, parseFloat(el.dataset.target) || 0));
    playGraphics(document);
}

// Elemen di luar .fade-up tetap perlu dijalankan
window.addEventListener('load', () => {
    document.querySelectorAll('[data-width], [data-dash]').forEach(el => {
        if (!el.closest('.fade-up')) playGraphics(el.parentElement || document);
    });
});

/* ---------- Modal ---------- */
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('is-open');
}

function closeModal(modal) {
    if (modal) modal.classList.remove('is-open');
}

document.querySelectorAll('[data-open-modal]').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.openModal));
});

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', e => {
        if (e.target === modal || e.target.closest('[data-close-modal]')) closeModal(modal);
    });
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.modal.is-open').forEach(closeModal);
});

// Tombol ubah: isi form modal dari atribut data-record (JSON), cocokkan lewat atribut name
document.querySelectorAll('[data-edit-modal]').forEach(btn => {
    btn.addEventListener('click', () => {
        const modal = document.getElementById(btn.dataset.editModal);
        if (!modal) return;
        const record = JSON.parse(btn.dataset.record || '{}');

        Object.keys(record).forEach(key => {
            const field = modal.querySelector('[name="' + key + '"]');
            if (field) field.value = record[key] ?? '';
        });

        // Teks biasa (bukan input) yang ikut diisi, misalnya nama pegawai di modal absensi
        modal.querySelectorAll('[data-fill]').forEach(el => {
            el.textContent = record[el.dataset.fill] ?? '';
        });

        openModal(btn.dataset.editModal);
    });
});

/* ---------- Dialog konfirmasi ---------- */
function showDialog({ title, text, tone, icon, confirmText, cancelText, onConfirm }) {
    const overlay = document.createElement('div');
    overlay.className = 'modal is-open';
    overlay.innerHTML =
        '<div class="modal-panel dialog-panel tone-' + tone + '">' +
            '<div class="dialog-icon">' + icon + '</div>' +
            '<h3></h3><p></p>' +
            '<div class="modal-foot"></div>' +
        '</div>';

    overlay.querySelector('h3').textContent = title;
    overlay.querySelector('p').textContent = text;

    const foot = overlay.querySelector('.modal-foot');
    const close = () => overlay.remove();

    if (cancelText) {
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'btn btn-soft';
        cancel.textContent = cancelText;
        cancel.addEventListener('click', close);
        foot.appendChild(cancel);
    }

    const ok = document.createElement('button');
    ok.type = 'button';
    ok.className = 'btn ' + (tone === 'pink' ? 'btn-danger' : 'btn-primary');
    ok.textContent = confirmText;
    ok.addEventListener('click', () => {
        close();
        if (onConfirm) onConfirm();
    });
    foot.appendChild(ok);

    overlay.addEventListener('click', e => { if (e.target === overlay) close(); });
    document.body.appendChild(overlay);
    ok.focus();
}

const dialogIcons = {
    trash: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></svg>',
    power: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v9M6.3 6.3a8 8 0 1 0 11.4 0"/></svg>',
    block: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg>'
};

// Tombol hapus: data-delete-form (id form), data-id, data-label, opsional data-blocked-text
document.querySelectorAll('[data-delete-form]').forEach(btn => {
    btn.addEventListener('click', () => {
        if (btn.dataset.blockedText) {
            showDialog({
                title: 'Tidak Dapat Dihapus',
                text: btn.dataset.blockedText,
                tone: 'orange',
                icon: dialogIcons.block,
                confirmText: 'Mengerti'
            });
            return;
        }

        showDialog({
            title: 'Hapus ' + (btn.dataset.kind || 'data') + '?',
            text: 'Apakah Anda yakin ingin menghapus "' + btn.dataset.label + '"? Tindakan ini tidak bisa dibatalkan.',
            tone: 'pink',
            icon: dialogIcons.trash,
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal',
            onConfirm: () => {
                const form = document.getElementById(btn.dataset.deleteForm);
                form.querySelector('[name="id"]').value = btn.dataset.id;
                form.submit();
            }
        });
    });
});

// Tombol keluar
document.querySelectorAll('[data-logout]').forEach(link => {
    link.addEventListener('click', e => {
        e.preventDefault();
        showDialog({
            title: 'Keluar dari sistem?',
            text: 'Sesi Anda akan diakhiri dan Anda perlu login kembali.',
            tone: 'violet',
            icon: dialogIcons.power,
            confirmText: 'Ya, Keluar',
            cancelText: 'Batal',
            onConfirm: () => { window.location.href = link.href; }
        });
    });
});

/* ---------- Tab ---------- */
document.querySelectorAll('[data-tabs]').forEach(group => {
    const buttons = group.querySelectorAll('.tab-btn');
    const panels = group.querySelectorAll('.tab-panel');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.toggle('active', b === btn));
            panels.forEach(p => p.classList.toggle('active', p.dataset.panel === btn.dataset.tab));
        });
    });
});

/* ---------- Flash, WhatsApp, jam ---------- */
document.querySelectorAll('.flash-close').forEach(btn => {
    btn.addEventListener('click', () => dismissFlash(btn.closest('.flash')));
});

function dismissFlash(flash) {
    flash.classList.add('leaving');
    setTimeout(() => flash.remove(), 350);
}

// Pesan sukses hilang otomatis
document.querySelectorAll('.flash[data-autohide]').forEach(flash => {
    setTimeout(() => dismissFlash(flash), 6000);
});

// Buka WhatsApp otomatis setelah status diperbarui
const waNotice = document.querySelector('[data-wa-url]');
if (waNotice) window.open(waNotice.dataset.waUrl, '_blank');

const liveClock = document.getElementById('liveClock');
if (liveClock) {
    setInterval(() => {
        liveClock.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
    }, 1000);
}

// Isi otomatis akun contoh di halaman login
document.querySelectorAll('[data-fill-login]').forEach(btn => {
    btn.addEventListener('click', () => {
        const [user, pass] = btn.dataset.fillLogin.split(':');
        document.getElementById('username').value = user;
        document.getElementById('password').value = pass;
    });
});

// Tombol mata untuk menampilkan/menyembunyikan password
const pwToggle = document.getElementById('pwToggle');
if (pwToggle) {
    const pwInput = document.getElementById('password');
    pwToggle.addEventListener('click', () => {
        const tampil = pwInput.type === 'password';
        pwInput.type = tampil ? 'text' : 'password';
        pwToggle.querySelector('.pw-show').classList.toggle('hidden', tampil);
        pwToggle.querySelector('.pw-hide').classList.toggle('hidden', !tampil);
        pwToggle.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        pwInput.focus();
    });
}
