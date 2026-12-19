<?php
/**
 * Helper tampilan (ikon, escape, warna status)
 * Hanya dipakai oleh file di views/web, tidak menyentuh logika bisnis.
 */

/**
 * Singkatan htmlspecialchars agar view lebih ringkas
 */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Daftar path SVG (viewBox 24x24, gaya garis)
 */
function iconPaths(): array {
    return [
        'eye'        => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'    => '<path d="M3 3l18 18"/><path d="M10.6 6.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.2M6.5 6.9A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
        'mail'       => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3.5 7.5 12 13l8.500-5.500"/>',
        'pin'        => '<path d="M12 21s7-5.700 7-11a7 7 0 0 0-14 0c0 5.300 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>',
        'dashboard'  => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
        'paw'        => '<circle cx="5.5" cy="11" r="1.8"/><circle cx="9.5" cy="6" r="1.8"/><circle cx="14.5" cy="6" r="1.8"/><circle cx="18.5" cy="11" r="1.8"/><path d="M12 12c-3 0-5.5 3-5.5 5.2 0 1.6 1.4 2.3 3 2 .9-.2 1.7-.5 2.5-.5s1.6.3 2.5.5c1.6.3 3-.4 3-2C17.5 15 15 12 12 12z"/>',
        'cat'        => '<path d="M4 4l4 3h8l4-3v8a8 8 0 0 1-16 0z"/><circle cx="9" cy="12" r=".6"/><circle cx="15" cy="12" r=".6"/><path d="M11 15.5h2M12 15.5v1.5"/>',
        'dog'        => '<path d="M7.5 7h9c1.4 0 2.5 1.1 2.5 2.5V14a7 7 0 0 1-14 0V9.5C5 8.1 6.1 7 7.5 7z"/><path d="M5 9 3 6l2-2.5L7.5 7M19 9l2-3-2-2.5L16.5 7"/><circle cx="9.5" cy="12" r=".6"/><circle cx="14.5" cy="12" r=".6"/><path d="M10.5 16h3"/>',
        'rabbit'     => '<path d="M8.5 11C7 8 7 3.5 9 3c1.5-.4 2 2.5 2 5M15.5 11C17 8 17 3.5 15 3c-1.5-.4-2 2.5-2 5"/><path d="M12 9c-3.5 0-6 2.3-6 5.500S8.500 20 12 20s6-2.300 6-5.500S15.500 9 12 9z"/><circle cx="9.500" cy="14" r=".6"/><circle cx="14.500" cy="14" r=".6"/>',
        'login'      => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>',
        'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'receipt'    => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
        'cage'       => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="M9 4v16M15 4v16M3 12h18"/>',
        'users'      => '<circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 3-6 6.500-6s6.500 2.500 6.500 6"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7M18 14.300c2.200.7 3.500 2.700 3.500 5.700"/>',
        'user'       => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.500-7 8-7s8 3 8 7"/>',
        'shield'     => '<path d="M12 3l8 3v6c0 5-3.500 8-8 9-4.500-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'scissors'   => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.100 15.900M14.500 14.500 20 20M8.100 8.100 12 12"/>',
        'chart'      => '<path d="M3 3v18h18"/><path d="M7 15l4-5 3 3 5-7"/>',
        'calendar'   => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4M9 15l2 2 4-4"/>',
        'plus'       => '<path d="M12 5v14M5 12h14"/>',
        'edit'       => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13.500 6.500l4 4"/>',
        'trash'      => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>',
        'x'          => '<path d="M6 6l12 12M18 6 6 18"/>',
        'search'     => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'power'      => '<path d="M12 3v9M6.300 6.300a8 8 0 1 0 11.400 0"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'chevron'    => '<path d="M6 9l6 6 6-6"/>',
        'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'back'       => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'check'      => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'warning'    => '<path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/>',
        'info'       => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'error'      => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        'wallet'     => '<rect x="3" y="6" width="18" height="14" rx="3"/><path d="M7 6V4h9v2M16 13h5v4h-5a2 2 0 0 1 0-4z"/>',
        'bed'        => '<path d="M3 18V8M3 14h18v4M21 18v-5a3 3 0 0 0-3-3h-7v4"/><circle cx="7" cy="11.500" r="1.500"/>',
        'pie'        => '<path d="M21 12A9 9 0 1 1 12 3v9z"/><path d="M15 3.500A9 9 0 0 1 20.500 9H15z"/>',
        'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'whatsapp'   => '<path d="M4 20l1.300-4A8 8 0 1 1 8 18.700z"/><path d="M9 9.500c0 3 2 5 5 5l1.500-1.500-2-1-1 .8c-.8-.4-1.500-1.200-1.800-2l.8-1-1-2z"/>',
        'download'   => '<path d="M12 4v11M7 11l5 5 5-5M4 20h16"/>',
        'printer'    => '<path d="M7 8V3h10v5"/><rect x="3" y="8" width="18" height="9" rx="2"/><path d="M7 14h10v7H7z"/>',
        'refresh'    => '<path d="M20 12a8 8 0 1 1-2.500-5.800M20 4v5h-5"/>',
        'lock'       => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'crown'      => '<path d="M3 8l4 4 5-7 5 7 4-4-2 11H5z"/>',
        'coffee'     => '<path d="M5 8h12v6a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5zM17 10h2a2 2 0 0 1 0 4h-2M8 3v2M12 3v2"/>',
        'sparkle'    => '<path d="M12 3l1.800 5.200L19 10l-5.200 1.800L12 17l-1.800-5.200L5 10l5.200-1.800z"/><path d="M19 17v4M17 19h4"/>',
        'carrot'     => '<path d="M5 19c-.8-4.500 1.500-9.500 6-12l6 6c-2.500 4.500-7.500 6.800-12 6z"/><path d="M9.500 12l1.500 1.500M7.500 15.500l1.500 1.500M13 9.500l1.200 1.200"/><path d="M14 5c.8-1.500 2.200-2 3.500-1.500M17 8c1.500-.5 2.800-.2 3.500 1M12.500 5.500 12 3"/>',
        'bone'       => '<g transform="rotate(-35 12 12)"><circle cx="5.500" cy="9" r="2.300"/><circle cx="5.500" cy="15" r="2.300"/><circle cx="18.500" cy="9" r="2.300"/><circle cx="18.500" cy="15" r="2.300"/><path d="M7.600 10.600h8.800M7.600 13.400h8.800"/></g>',
        'fish'       => '<path d="M2 12c3-4.500 8-6 12-3.500L20 6v12l-6-2.500C10 18 5 16.500 2 12z"/><circle cx="7.500" cy="11.200" r=".7"/>',
        'bowl'       => '<path d="M3 12h18l-1.500 6.500a2 2 0 0 1-2 1.500h-11a2 2 0 0 1-2-1.500z"/><circle cx="8.500" cy="8.500" r="1.200"/><circle cx="12" cy="7" r="1.200"/><circle cx="15.500" cy="8.500" r="1.200"/>',
        'ball'       => '<circle cx="12" cy="12" r="9"/><path d="M5.500 5.500c3.500 3 3.500 10 0 13M18.500 5.500c-3.500 3-3.500 10 0 13"/>',
        'leaf'       => '<path d="M5 19c0-8 5-14 15-14 0 10-6 15-14 15"/><path d="M5 19 13 11"/>',
        'home'       => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10M10 20v-6h4v6"/>',
    ];
}

/**
 * Render ikon SVG inline
 * @param string $name  nama ikon (lihat iconPaths)
 * @param int    $size  ukuran dalam px
 */
function icon(string $name, int $size = 18): string {
    $paths = iconPaths();
    $body = $paths[$name] ?? $paths['paw'];
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" '
         . 'stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . $body . '</svg>';
}

/**
 * Identitas tiap jenis hewan: ikon hewan, ikon khas, warna tema, dan foto
 * Dipakai di semua halaman supaya warna dan ikon selalu konsisten
 */
function speciesMeta(string $jenis): array {
    $map = [
        'Kucing'  => ['icon' => 'cat',    'item' => 'fish',   'item_label' => 'Ikan',   'tone' => 'orange',
                      'photos' => ['cat-persian.jpg', 'cat-tabby.jpg']],
        'Anjing'  => ['icon' => 'dog',    'item' => 'bone',   'item_label' => 'Tulang', 'tone' => 'sky',
                      'photos' => ['dog-beagle.jpg', 'dog-maltese.jpg', 'dog-chihuahua.jpg', 'dog-corgi.jpg']],
        'Kelinci' => ['icon' => 'rabbit', 'item' => 'carrot', 'item_label' => 'Wortel', 'tone' => 'violet',
                      'photos' => ['rabbit-angora.jpg']],
    ];
    return $map[$jenis] ?? ['icon' => 'paw', 'item' => 'paw', 'item_label' => 'Hewan', 'tone' => 'gray', 'photos' => ['dog-samoyed.jpg']];
}

/**
 * Foto untuk jenis hewan tertentu, dipilih bergantian berdasarkan angka seed (misalnya id hewan)
 */
function speciesPhoto(string $jenis, int $seed = 0): string {
    $photos = speciesMeta($jenis)['photos'];
    return 'assets/img/' . $photos[abs($seed) % count($photos)];
}

/**
 * Avatar bulat berisi foto hewan, dengan cincin warna dan lencana ikon sesuai jenisnya
 */
function petAvatar(string $jenis, int $seed = 0, int $size = 44): string {
    $sp = speciesMeta($jenis);
    return '<span class="pet-avatar tone-' . $sp['tone'] . '" style="--size:' . $size . 'px">'
         . '<img src="' . e(speciesPhoto($jenis, $seed)) . '" alt="' . e($jenis) . '" loading="lazy">'
         . '<i class="pet-avatar-chip">' . icon($sp['icon'], max(10, (int)($size * 0.28))) . '</i>'
         . '</span>';
}

/**
 * Lencana kecil berisi ikon dan nama jenis hewan
 */
function speciesBadge(string $jenis): string {
    $sp = speciesMeta($jenis);
    return '<span class="badge tone-' . $sp['tone'] . '">' . icon($sp['icon'], 13) . ' ' . e($jenis) . '</span>';
}

/**
 * Warna badge untuk status transaksi, layanan, dan absensi
 */
function statusTone(string $status): string {
    $map = [
        'Menginap'       => 'orange',
        'Siap Diambil'   => 'mint',
        'Selesai'        => 'green',
        'Belum Diproses' => 'yellow',
        'Dalam Proses'   => 'sky',
        'Tidak Ada'      => 'gray',
        'Kosong'         => 'green',
        'Terisi'         => 'red',
        'Hadir'          => 'green',
        'Izin'           => 'yellow',
        'Sakit'          => 'pink',
    ];
    return $map[$status] ?? 'gray';
}

/**
 * Judul halaman dengan kata terakhir diberi warna gradasi
 */
function gradientTitle(string $text): string {
    $text = trim($text);
    $pos = strrpos($text, ' ');
    if ($pos === false) {
        return '<span class="gradient-text">' . e($text) . '</span>';
    }
    return e(substr($text, 0, $pos)) . ' <span class="gradient-text">' . e(substr($text, $pos + 1)) . '</span>';
}

/**
 * Format angka rupiah tanpa prefix (untuk atribut data-target counter)
 */
function counterAttr(int $value, string $prefix = '', string $suffix = ''): string {
    return 'data-target="' . $value . '" data-prefix="' . e($prefix) . '" data-suffix="' . e($suffix) . '"';
}

/**
 * Warna badge kategori layanan (konsisten untuk nama yang sama)
 */
function categoryTone(string $kategori): string {
    $tones = ['pink', 'orange', 'mint', 'sky', 'violet'];
    return $tones[abs(crc32(strtolower($kategori))) % count($tones)];
}

/**
 * Kartu menu besar untuk dashboard.
 * Tiap item: [judul, url, ikon, tone, deskripsi singkat, lencana (opsional)]
 * Item dengan $item['utama'] = true tampil lebih besar (menu yang paling sering dipakai).
 */
function menuTile(array $item): string {
    [$judul, $url, $ico, $tone, $desc] = $item;
    $badge = $item[5] ?? '';
    $utama = !empty($item['utama']);

    $html = '<a href="' . e($url) . '" class="menu-tile tone-' . e($tone) . ($utama ? ' is-main' : '') . ' fade-up">';
    $html .= '<span class="menu-tile-icon">' . icon($ico, $utama ? 30 : 26) . '</span>';
    if ($badge !== '') {
        $html .= '<span class="menu-tile-badge">' . e($badge) . '</span>';
    }
    $html .= '<span class="menu-tile-text"><strong>' . e($judul) . '</strong><small>' . e($desc) . '</small></span>';
    $html .= '<span class="menu-tile-go">' . icon('arrow', 16) . '</span>';
    $html .= '</a>';
    return $html;
}

/**
 * Satu kelompok menu: judul kecil di atas lalu deretan kartu
 */
function menuGroup(string $judul, string $ikon, array $items): string {
    // Lebar kartu biasa menyesuaikan jumlahnya agar baris terakhir tidak bolong
    $biasa = count(array_filter($items, fn($i) => empty($i['utama'])));
    $mains = count($items) - $biasa;
    $lebar = $mains === 3 ? 'm-3' : ($biasa === 1 ? 'w-6' : ($biasa === 2 ? 'w-3' : 'w-2'));

    $html = '<div class="menu-group fade-up"><h3 class="menu-group-title">' . icon($ikon, 16) . ' ' . e($judul) . '</h3>';
    $html .= '<div class="menu-grid ' . $lebar . '">';
    foreach ($items as $item) {
        $html .= menuTile($item);
    }
    return $html . '</div></div>';
}

/**
 * Alamat aset dengan penanda versi (waktu ubah file) agar browser selalu memuat CSS/JS terbaru
 */
function asset(string $path): string {
    $file = __DIR__ . '/../' . $path;
    $versi = is_file($file) ? filemtime($file) : time();
    return $path . '?v=' . $versi;
}
