<#
  Simulasi brute force login TERHADAP APLIKASI SENDIRI (lingkungan uji).
  Tujuan: membuktikan bahwa login gagal tercatat, rate limiter mengunci akun,
  dan alert Grafana terkirim ke Discord.

  Pemakaian (PowerShell, dari folder proyek):
    powershell -ExecutionPolicy Bypass -File tools\simulasi-bruteforce.ps1
  Parameter opsional:
    -Target https://localhost   -Username admin   -Jumlah 6

  JANGAN dijalankan terhadap sistem milik orang lain / BP Batam.
#>
param(
    [string]$Target   = "https://localhost",
    [string]$Username = "admin",
    [int]$Jumlah      = 6
)

$jar = Join-Path $env:TEMP "core-sim-cookies.txt"
Remove-Item $jar -ErrorAction SilentlyContinue

# Ambil halaman login sekali untuk mendapatkan cookie sesi + token CSRF
$html  = (curl.exe -sk -c $jar -b $jar "$Target/login") -join "`n"
$token = [regex]::Match($html, 'name="_token"\s+value="([^"]+)"').Groups[1].Value
if (-not $token) { Write-Host "Token CSRF tidak ditemukan. Apakah aplikasi berjalan di $Target ?"; exit 1 }

for ($i = 1; $i -le $Jumlah; $i++) {
    $code = curl.exe -sk -o NUL -w "%{http_code}" -c $jar -b $jar -X POST "$Target/login" `
        --data-urlencode "_token=$token" `
        --data-urlencode "username=$Username" `
        --data-urlencode "password=PasswordSalah-$i"
    Write-Host ("Percobaan {0}: username={1} -> HTTP {2}" -f $i, $Username, $code)
    Start-Sleep -Seconds 2
}

Write-Host "Selesai. Cek Activity Log, dashboard Grafana, dan channel Discord."
Remove-Item $jar -ErrorAction SilentlyContinue
