#!/bin/bash
echo "========================================================"
echo "      PAWHOTEL & SALON - WEB ADMIN PANEL (PHP)"
echo "========================================================"
echo ""

if ! command -v php &> /dev/null
then
    echo "[PERHATIAN] PHP tidak ditemukan di PATH sistem!"
    echo "Silakan instal PHP terlebih dahulu (cth: sudo apt install php php-sqlite3 atau brew install php)"
    exit 1
fi

echo "[OK] Menjalankan PHP Built-in Web Server di http://localhost:8000 ..."
echo "[INFO] Tekan Ctrl+C untuk menghentikan server."
echo ""

# Buka browser otomatis jika tersedia
if command -v xdg-open &> /dev/null; then
    (sleep 2 && xdg-open http://localhost:8000/landing.php) &
elif command -v open &> /dev/null; then
    (sleep 2 && open http://localhost:8000/landing.php) &
fi

php -S localhost:8000
