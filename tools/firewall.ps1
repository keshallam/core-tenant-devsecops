<#
  CORE Tenant - aturan Windows Defender Firewall (lapisan firewall host)

  Tujuan : port aplikasi & layanan internal hanya bisa dipakai dari laptop ini
           sendiri (loopback), tidak dari perangkat lain di jaringan (Wi-Fi kos,
           kampus, dll.). Lalu lintas loopback (127.0.0.1) tidak difilter oleh
           Windows Firewall, sehingga aplikasi tetap bisa dibuka di laptop.

  Wajib  : PowerShell "Run as Administrator".

  Pakai  :
    powershell -ExecutionPolicy Bypass -File tools\firewall.ps1            # pasang aturan
    powershell -ExecutionPolicy Bypass -File tools\firewall.ps1 -Status    # lihat aturan
    powershell -ExecutionPolicy Bypass -File tools\firewall.ps1 -Hapus     # hapus aturan
#>
param([switch]$Status, [switch]$Hapus)

$Grup = "CORE Tenant"

$Aturan = @(
  @{ Nama = "CORE Tenant - Blokir akses LAN ke web (80, 443)";              Port = @(80, 443);   Alasan = "Aplikasi Docker hanya untuk laptop sendiri" },
  @{ Nama = "CORE Tenant - Blokir akses LAN ke Laravel dev (8000)";          Port = @(8000);      Alasan = "php artisan serve (Laragon) tidak untuk jaringan" },
  @{ Nama = "CORE Tenant - Blokir akses LAN ke Grafana (3000)";              Port = @(3000);      Alasan = "Dashboard & log keamanan bersifat internal" },
  @{ Nama = "CORE Tenant - Blokir akses LAN ke MySQL & PHP-FPM (3306, 9000)"; Port = @(3306, 9000); Alasan = "Layanan internal: MySQL Laragon (root tanpa password) & FastCGI tanpa autentikasi" }
)

$admin = ([Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
if (-not $admin -and -not $Status) {
  Write-Host "Jalankan PowerShell sebagai Administrator (klik kanan -> Run as administrator)." -ForegroundColor Red
  exit 1
}

if ($Hapus) {
  Get-NetFirewallRule -Group $Grup -ErrorAction SilentlyContinue | Remove-NetFirewallRule
  Write-Host "Aturan grup '$Grup' dihapus." -ForegroundColor Yellow
  exit 0
}

if (-not $Status) {
  foreach ($a in $Aturan) {
    Get-NetFirewallRule -DisplayName $a.Nama -ErrorAction SilentlyContinue | Remove-NetFirewallRule
    New-NetFirewallRule -DisplayName $a.Nama -Group $Grup -Description $a.Alasan `
      -Direction Inbound -Protocol TCP -LocalPort $a.Port -Action Block -Profile Any | Out-Null
    Write-Host ("Dipasang: {0}" -f $a.Nama) -ForegroundColor Green
  }
}

Write-Host "`n== Aturan firewall grup '$Grup' ==" -ForegroundColor Cyan
Get-NetFirewallRule -Group $Grup -ErrorAction SilentlyContinue | ForEach-Object {
  $p = $_ | Get-NetFirewallPortFilter
  [pscustomobject]@{
    Aturan  = $_.DisplayName
    Arah    = $_.Direction
    Aksi    = $_.Action
    Aktif   = $_.Enabled
    Port    = ($p.LocalPort -join ",")
  }
} | Format-Table -AutoSize
