<#
.SYNOPSIS
    Menjalankan demo sementara Portal Informasi Kantor Cabang melalui Cloudflare Quick Tunnel.
.DESCRIPTION
    Kompatibel dengan Windows PowerShell 5.1.
    - Tidak mengubah berkas .env.
    - Seluruh variabel produksi hanya disetel pada lingkungan proses (process env).
    - Membersihkan config cache jika ada agar env proses pasti berlaku.
    - Mematikan seluruh proses yang dibuat (cloudflared, serve, schedule:work, queue:work) saat Ctrl+C / keluar.
.PARAMETER Port
    Port HTTP lokal untuk php artisan serve (default: 8000).
#>
param(
    [int]$Port = 8000
)

$ErrorActionPreference = 'Stop'
$RepoRoot = Split-Path -Parent $PSScriptRoot
Set-Location $RepoRoot

Write-Host '=== Pemeriksaan Prasyarat Demo Cloudflare Quick Tunnel ===' -ForegroundColor Cyan

# 1. Cek PHP
$phpCmd = Get-Command php -ErrorAction SilentlyContinue
if (-not $phpCmd) {
    Write-Host '[FAIL] PHP tidak ditemukan di PATH.' -ForegroundColor Red
    exit 1
}
$phpVer = (& php -r 'echo PHP_VERSION;')
Write-Host "[PASS] PHP ditemukan: $phpVer ($($phpCmd.Source))" -ForegroundColor Green

# 2. Cek PostgreSQL (port 5432 pada 127.0.0.1)
$pgReachable = $false
try {
    $client = New-Object System.Net.Sockets.TcpClient
    $async = $client.BeginConnect('127.0.0.1', 5432, $null, $null)
    $connected = $async.AsyncWaitHandle.WaitOne(2000, $false)
    if ($connected -and $client.Connected) {
        $pgReachable = $true
    }
    $client.Close()
} catch {
    $pgReachable = $false
}
if (-not $pgReachable) {
    Write-Host '[FAIL] PostgreSQL tidak merespons di 127.0.0.1:5432. Nyalakan layanan PostgreSQL terlebih dahulu.' -ForegroundColor Red
    exit 1
}
Write-Host '[PASS] PostgreSQL aktif di 127.0.0.1:5432.' -ForegroundColor Green

# 3. Cek public/build
$manifestPath = Join-Path $RepoRoot 'public\build\manifest.json'
if (-not (Test-Path $manifestPath)) {
    Write-Host '[FAIL] public\build\manifest.json tidak ditemukan. Jalankan: npm run build' -ForegroundColor Red
    exit 1
}
Write-Host '[PASS] Aset produksi public\build\manifest.json tersedia.' -ForegroundColor Green

# 4. Cek cloudflared
$cfCmd = Get-Command cloudflared -ErrorAction SilentlyContinue
if (-not $cfCmd) {
    Write-Host '[FAIL] cloudflared belum terpasang di komputer ini.' -ForegroundColor Red
    Write-Host 'Pasang terlebih dahulu dengan perintah berikut:' -ForegroundColor Yellow
    Write-Host '  winget install --id Cloudflare.cloudflared' -ForegroundColor White
    exit 1
}
Write-Host "[PASS] cloudflared ditemukan: $($cfCmd.Source)" -ForegroundColor Green

# 5. Pastikan tidak ada config cache lama agar variabel lingkungan proses benar-benar berlaku
$configCachePath = Join-Path $RepoRoot 'bootstrap\cache\config.php'
if (Test-Path $configCachePath) {
    Write-Host '[INFO] Menghapus bootstrap\cache\config.php agar env proses berlaku...' -ForegroundColor Yellow
    & php artisan config:clear | Out-Null
    if ($LASTEXITCODE -ne 0) {
        Write-Host '[FAIL] Gagal menghapus config cache.' -ForegroundColor Red
        exit 1
    }
}
Write-Host '[PASS] Config cache bersih (env proses akan dibaca langsung).' -ForegroundColor Green

$LocalUrl = "http://127.0.0.1:$Port"
$LogDir = Join-Path $env:TEMP ('jr-demo-tunnel-' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
New-Item -ItemType Directory -Force -Path $LogDir | Out-Null

$cfOutLog = Join-Path $LogDir 'cloudflared.out.log'
$cfErrLog = Join-Path $LogDir 'cloudflared.err.log'
$serveOutLog = Join-Path $LogDir 'serve.out.log'
$serveErrLog = Join-Path $LogDir 'serve.err.log'
$schedOutLog = Join-Path $LogDir 'schedule.out.log'
$schedErrLog = Join-Path $LogDir 'schedule.err.log'
$queueOutLog = Join-Path $LogDir 'queue.out.log'
$queueErrLog = Join-Path $LogDir 'queue.err.log'

$SpawnedProcs = New-Object System.Collections.ArrayList

function Stop-SpawnedProcessTree {
    param([System.Diagnostics.Process]$Proc)
    if ($null -eq $Proc) { return }
    try {
        if (-not $Proc.HasExited) {
            & taskkill /T /F /PID $Proc.Id 2>&1 | Out-Null
        }
    } catch {
        # Abaikan jika proses sudah berhenti
    }
}

try {
    # 6. Jalankan Cloudflare Quick Tunnel dan ambil URL *.trycloudflare.com
    Write-Host "Menyalakan Cloudflare Quick Tunnel menuju $LocalUrl ..." -ForegroundColor Cyan
    $cfProc = Start-Process -FilePath $cfCmd.Source `
        -ArgumentList @('tunnel', '--no-autoupdate', '--url', $LocalUrl) `
        -RedirectStandardOutput $cfOutLog `
        -RedirectStandardError $cfErrLog `
        -WindowStyle Hidden `
        -PassThru
    [void]$SpawnedProcs.Add($cfProc)

    $TunnelUrl = $null
    $deadline = (Get-Date).AddSeconds(45)
    while ((Get-Date) -lt $deadline) {
        if ($cfProc.HasExited) {
            Write-Host '[FAIL] cloudflared berhenti lebih awal. Periksa log:' -ForegroundColor Red
            if (Test-Path $cfErrLog) { Get-Content $cfErrLog -Tail 20 }
            exit 1
        }
        $combined = ''
        if (Test-Path $cfErrLog) { $combined += (Get-Content $cfErrLog -Raw -ErrorAction SilentlyContinue) }
        if (Test-Path $cfOutLog) { $combined += (Get-Content $cfOutLog -Raw -ErrorAction SilentlyContinue) }
        if ($combined -match 'https://[a-z0-9-]+\.trycloudflare\.com') {
            $TunnelUrl = $Matches[0]
            break
        }
        Start-Sleep -Milliseconds 500
    }

    if (-not $TunnelUrl) {
        Write-Host '[FAIL] Tidak berhasil memperoleh URL trycloudflare.com dalam 45 detik.' -ForegroundColor Red
        if (Test-Path $cfErrLog) { Get-Content $cfErrLog -Tail 20 }
        exit 1
    }

    Write-Host "[PASS] Tunnel aktif: $TunnelUrl" -ForegroundColor Green

    # 7. Setel variabel lingkungan HANYA pada proses ini (diwariskan ke child process, tidak mengubah .env)
    $env:APP_ENV = 'production'
    $env:APP_DEBUG = 'false'
    $env:APP_URL = $TunnelUrl
    $env:TRUSTED_PROXIES = '127.0.0.1'
    $env:SESSION_SECURE_COOKIE = 'true'
    $env:APP_ALLOW_INDEXING = 'false'
    $env:MAIL_MAILER = 'log'

    # 8. Jalankan Laravel server, schedule:work, dan queue:work
    $serveProc = Start-Process -FilePath $phpCmd.Source `
        -ArgumentList @('-d', 'opcache.enable_cli=1', 'artisan', 'serve', '--host=127.0.0.1', "--port=$Port", '--no-reload') `
        -WorkingDirectory $RepoRoot `
        -RedirectStandardOutput $serveOutLog `
        -RedirectStandardError $serveErrLog `
        -WindowStyle Hidden `
        -PassThru
    [void]$SpawnedProcs.Add($serveProc)

    $schedProc = Start-Process -FilePath $phpCmd.Source `
        -ArgumentList @('artisan', 'schedule:work') `
        -WorkingDirectory $RepoRoot `
        -RedirectStandardOutput $schedOutLog `
        -RedirectStandardError $schedErrLog `
        -WindowStyle Hidden `
        -PassThru
    [void]$SpawnedProcs.Add($schedProc)

    $queueProc = Start-Process -FilePath $phpCmd.Source `
        -ArgumentList @('artisan', 'queue:work', '--tries=3', '--max-time=3600') `
        -WorkingDirectory $RepoRoot `
        -RedirectStandardOutput $queueOutLog `
        -RedirectStandardError $queueErrLog `
        -WindowStyle Hidden `
        -PassThru
    [void]$SpawnedProcs.Add($queueProc)

    # Tunggu server lokal siap
    $ready = $false
    $srvDeadline = (Get-Date).AddSeconds(20)
    while ((Get-Date) -lt $srvDeadline) {
        try {
            $resp = Invoke-WebRequest -Uri "$LocalUrl/up" -UseBasicParsing -TimeoutSec 2
            if ($resp.StatusCode -eq 200) { $ready = $true; break }
        } catch {
            Start-Sleep -Milliseconds 400
        }
    }
    if (-not $ready) {
        Write-Host "[FAIL] Server lokal $LocalUrl tidak merespons /up." -ForegroundColor Red
        exit 1
    }

    Write-Host ''
    Write-Host '================================================================' -ForegroundColor Cyan
    Write-Host "  DEMO SIAP DIAKSES: $TunnelUrl" -ForegroundColor Green
    Write-Host "  Server lokal     : $LocalUrl (APP_ENV=production, DEBUG=false)" -ForegroundColor Gray
    Write-Host '  Worker aktif     : serve, schedule:work, queue:work, cloudflared' -ForegroundColor Gray
    Write-Host '  Log sementara    : ' $LogDir -ForegroundColor Gray
    Write-Host '  Tekan Ctrl+C untuk menghentikan seluruh proses demo.' -ForegroundColor Yellow
    Write-Host '================================================================' -ForegroundColor Cyan
    Write-Host ''

    while ($true) {
        Start-Sleep -Seconds 2
        if ($cfProc.HasExited -or $serveProc.HasExited) {
            Write-Host '[WARN] Salah satu proses utama berhenti. Menghentikan seluruh layanan demo...' -ForegroundColor Yellow
            break
        }
    }
} finally {
    Write-Host ''
    Write-Host 'Menghentikan seluruh proses demo yang dibuat skrip ini...' -ForegroundColor Cyan
    for ($i = $SpawnedProcs.Count - 1; $i -ge 0; $i--) {
        Stop-SpawnedProcessTree -Proc $SpawnedProcs[$i]
    }
    Remove-Item -Recurse -Force $LogDir -ErrorAction SilentlyContinue
    Write-Host '[OK] Semua proses demo telah dihentikan.' -ForegroundColor Green
}
