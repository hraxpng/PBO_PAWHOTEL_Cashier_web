$Host.UI.RawUI.WindowTitle = "PawHotel & Salon - Localhost Server"

function Find-PhpBinary {
    $cmd = Get-Command php -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    $candidates = @(
        "C:\xampp\php\php.exe",
        "C:\php\php.exe"
    )
    foreach ($c in $candidates) {
        if (Test-Path $c) { return $c }
    }
    $laragon = Get-ChildItem "C:\laragon\bin\php\*\php.exe" -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($laragon) { return $laragon.FullName }
    return $null
}

$phpBin = Find-PhpBinary
if (-not $phpBin) {
    Write-Host "[PERHATIAN] PHP tidak ditemukan di sistem Anda!" -ForegroundColor Red
    Write-Host "Pasang XAMPP di C:\xampp atau PHP di C:\php." -ForegroundColor Yellow
    Read-Host "Tekan Enter untuk keluar"
    exit 1
}

$mysqldBin = "C:\xampp\mysql\bin\mysqld.exe"
$mysqlBin  = "C:\xampp\mysql\bin\mysql.exe"
$httpdBin  = "C:\xampp\apache\bin\httpd.exe"
$projectDir = $PSScriptRoot

function Wait-PortOpen {
    param([string]$HostName = "127.0.0.1", [int]$Port, [int]$TimeoutSeconds = 15)
    $deadline = (Get-Date).AddSeconds($TimeoutSeconds)
    while ((Get-Date) -lt $deadline) {
        $client = New-Object System.Net.Sockets.TcpClient
        try {
            $iar = $client.BeginConnect($HostName, $Port, $null, $null)
            if ($iar.AsyncWaitHandle.WaitOne(250, $false)) {
                $client.EndConnect($iar)
                $client.Close()
                return $true
            }
        } catch {}
        $client.Close()
        Start-Sleep -Milliseconds 250
    }
    return $false
}

function Stop-StartedProcesses {
    param([System.Collections.Generic.List[int]]$ProcIds)
    Write-Host ""
    Write-Host "[INFO] Menghentikan semua proses server..." -ForegroundColor Yellow
    foreach ($id in $ProcIds) {
        try {
            $p = Get-Process -Id $id -ErrorAction SilentlyContinue
            if ($p) {
                Stop-Process -Id $id -Force -ErrorAction SilentlyContinue
            }
        } catch {}
    }
    Write-Host "[OK] Semua server telah dimatikan." -ForegroundColor Green
}

while ($true) {
    Clear-Host
    Write-Host "========================================================" -ForegroundColor Cyan
    Write-Host "      PAWHOTEL & SALON - WEB ADMIN PANEL (PHP)" -ForegroundColor Cyan
    Write-Host "========================================================" -ForegroundColor Cyan
    Write-Host "[OK] PHP Ditemukan: $phpBin" -ForegroundColor Green
    Write-Host ""
    Write-Host "Pilih menu:"
    Write-Host "  [1] Jalankan Web Server (http://localhost:8000/landing.php - buka manual di browser)"
    Write-Host "  [2] Buka phpMyAdmin (Database: pawhotel_db) + Auto-Start Apache & MySQL"
    Write-Host "  [3] Buka File SQL Schema (database\schema.sql)"
    Write-Host "  [4] Buka Konsol SQLite (pawhotel.db)"
    Write-Host "  [0] Keluar"
    Write-Host ""

    $choice = Read-Host "Masukkan pilihan [0-4]"
    if ($choice -notin @("0", "1", "2", "3", "4")) {
        Write-Host "[INFO] Pilihan tidak valid. Silakan pilih angka 0-4." -ForegroundColor Yellow
        Start-Sleep -Seconds 1
        continue
    }

    if ($choice -eq "0") {
        break
    }
    elseif ($choice -eq "3") {
        Write-Host "[INFO] Membuka database\schema.sql ..." -ForegroundColor Cyan
        Start-Process (Join-Path $projectDir "database\schema.sql")
        Start-Sleep -Seconds 1
        continue
    }
    elseif ($choice -eq "4") {
        Write-Host ""
        Write-Host "[INFO] Konsol SQLite untuk pawhotel.db (ketik 'exit' untuk kembali)..." -ForegroundColor Cyan
        & $phpBin -r "require 'config/functions.php'; `$db = getDBConnection(); echo 'Terhubung ke SQLite (pawhotel.db).' . PHP_EOL; while (true) { echo 'sql> '; `$q = trim(fgets(STDIN)); if (`$q === 'exit' || `$q === 'quit') break; if (`$q === '') continue; try { `$st = `$db->query(`$q); if (`$st) { `$rows = `$st->fetchAll(PDO::FETCH_ASSOC); if (`$rows) { print_r(`$rows); } else { echo 'OK (' . `$st->rowCount() . ' rows)' . PHP_EOL; } } } catch (Exception `$e) { echo 'Error: ' . `$e->getMessage() . PHP_EOL; } }"
        continue
    }
    elseif ($choice -eq "2") {
        if (-not (Test-Path $mysqldBin) -or -not (Test-Path $httpdBin)) {
            Write-Host "[ERROR] Apache atau MySQL XAMPP tidak ditemukan di C:\xampp." -ForegroundColor Red
            Read-Host "Tekan Enter untuk kembali"
            continue
        }

        $startedPids = New-Object System.Collections.Generic.List[int]
        try {
            if (-not (Wait-PortOpen -Port 3306 -TimeoutSeconds 1)) {
                Write-Host "[INFO] Menyalakan MySQL server..." -ForegroundColor Cyan
                $mysqlProc = Start-Process -FilePath $mysqldBin -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini" -WorkingDirectory "C:\xampp\mysql\bin" -WindowStyle Hidden -PassThru
                $startedPids.Add($mysqlProc.Id)
                if (-not (Wait-PortOpen -Port 3306 -TimeoutSeconds 15)) {
                    throw "MySQL gagal menyala di port 3306."
                }
            } else {
                Write-Host "[OK] MySQL sudah berjalan di port 3306." -ForegroundColor Green
            }

            if (-not (Wait-PortOpen -Port 80 -TimeoutSeconds 1)) {
                Write-Host "[INFO] Menyalakan Apache server..." -ForegroundColor Cyan
                $httpdProc = Start-Process -FilePath $httpdBin -WorkingDirectory "C:\xampp\apache\bin" -WindowStyle Hidden -PassThru
                $startedPids.Add($httpdProc.Id)
                if (-not (Wait-PortOpen -Port 80 -TimeoutSeconds 15)) {
                    throw "Apache gagal menyala di port 80."
                }
            } else {
                Write-Host "[OK] Apache sudah berjalan di port 80." -ForegroundColor Green
            }

            if (Test-Path $mysqlBin) {
                $dbExists = & $mysqlBin -u root -N -B -e "SHOW DATABASES LIKE 'pawhotel_db';" 2>$null
                if (-not $dbExists) {
                    Write-Host "[INFO] Mengimpor database\schema.sql ke MySQL (pawhotel_db)..." -ForegroundColor Cyan
                    $schemaPath = Join-Path $projectDir "database\schema.sql"
                    Get-Content -Path $schemaPath -Raw -Encoding UTF8 | & $mysqlBin -u root
                }
            }

            $pmaUrl = "http://localhost/phpmyadmin/index.php?route=/database/structure&db=pawhotel_db"
            Write-Host "[OK] phpMyAdmin siap! Membuka $pmaUrl ..." -ForegroundColor Green
            Write-Host "[INFO] Tekan Ctrl + C untuk menghentikan semua server." -ForegroundColor Yellow
            Start-Process $pmaUrl

            while ($true) {
                Start-Sleep -Milliseconds 400
            }
        }
        finally {
            Stop-StartedProcesses -ProcIds $startedPids
        }
        break
    }
    elseif ($choice -eq "1") {
        $startedPids = New-Object System.Collections.Generic.List[int]
        try {
            if (Test-Path $mysqldBin) {
                if (-not (Wait-PortOpen -Port 3306 -TimeoutSeconds 1)) {
                    Write-Host "[INFO] Menyalakan MySQL server..." -ForegroundColor Cyan
                    $mysqlProc = Start-Process -FilePath $mysqldBin -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini" -WorkingDirectory "C:\xampp\mysql\bin" -WindowStyle Hidden -PassThru
                    $startedPids.Add($mysqlProc.Id)
                    Wait-PortOpen -Port 3306 -TimeoutSeconds 10 | Out-Null
                }
                if (Test-Path $mysqlBin) {
                    $dbExists = & $mysqlBin -u root -N -B -e "SHOW DATABASES LIKE 'pawhotel_db';" 2>$null
                    if (-not $dbExists) {
                        Write-Host "[INFO] Mengimpor database\schema.sql ke MySQL (pawhotel_db)..." -ForegroundColor Cyan
                        $schemaPath = Join-Path $projectDir "database\schema.sql"
                        Get-Content -Path $schemaPath -Raw -Encoding UTF8 | & $mysqlBin -u root
                    }
                }
            }

            Write-Host "[INFO] Menjalankan PHP Web Server di http://localhost:8000 ..." -ForegroundColor Cyan
            Write-Host "[INFO] Silakan buka manual di browser: http://localhost:8000/landing.php" -ForegroundColor Green
            Write-Host "[INFO] Tekan Ctrl + C untuk menghentikan semua server." -ForegroundColor Yellow

            $phpProc = Start-Process -FilePath $phpBin -ArgumentList "-S", "localhost:8000", "-t", $projectDir -WorkingDirectory $projectDir -NoNewWindow -PassThru
            $startedPids.Add($phpProc.Id)

            while (-not $phpProc.HasExited) {
                Start-Sleep -Milliseconds 300
            }
        }
        finally {
            Stop-StartedProcesses -ProcIds $startedPids
        }
        break
    }
}
