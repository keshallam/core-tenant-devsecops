<#
  CORE Tenant - uji IDS Suricata (hanya ke aplikasi SENDIRI di laptop ini)

  Mengirim pola serangan tiruan ke http://localhost (port 80) dan melakukan
  port scan dari kontainer "penyerang" di jaringan net_front, lalu menampilkan
  alert yang ditangkap Suricata (fast.log).

  Syarat : stack berjalan + IDS aktif:
           docker compose --profile ids up -d core-ids core-ids-log
  Pakai  : powershell -ExecutionPolicy Bypass -File tools\uji-ids.ps1
#>
$U = "http://localhost"
function Kirim($judul, $argumen) {
  Write-Host ("-> {0}" -f $judul) -ForegroundColor Cyan
  & curl.exe -s -o NUL @argumen
}

Write-Host "== B. Serangan aplikasi web (HTTP) ==" -ForegroundColor Yellow
Kirim "SQL injection UNION SELECT"   @("$U/tenant?search=1%27%20UNION%20SELECT%20password%20FROM%20users--")
Kirim "SQL injection OR 1=1"         @("$U/tenant?search=x%27%20or%201%3D1--")
Kirim "XSS di URL"                   @("$U/?q=%3Cscript%3Ealert(1)%3C/script%3E")
Kirim "Path traversal"               @("--path-as-is", "$U/../../etc/passwd")
Kirim "Akses berkas .env"            @("$U/.env")
Kirim "Web shell"                    @("$U/storage/shell.php?cmd=whoami")

Write-Host "== A3/C. Alat pemindai & kebijakan ==" -ForegroundColor Yellow
Kirim "User-Agent sqlmap"            @("-A", "sqlmap/1.8", "$U/")
Kirim "Login lewat HTTP tanpa TLS"   @("-X", "POST", "$U/login", "-d", "username=uji&password=uji")

Write-Host "== A1/A2. Port scan dari kontainer penyerang (net_front) ==" -ForegroundColor Yellow
docker run --rm --network core-tenant_net_front instrumentisto/nmap -Pn -sS -p 1-100,3306,9000 172.20.10.10

Write-Host "== Segmentasi: penyerang di net_front mencoba MySQL langsung ==" -ForegroundColor Yellow
docker run --rm --network core-tenant_net_front instrumentisto/nmap -Pn -p 3306 172.20.30.30

Start-Sleep -Seconds 3
Write-Host "`n== Alert yang ditangkap Suricata (fast.log) ==" -ForegroundColor Green
docker compose --profile ids exec -T core-ids tail -n 40 /var/log/suricata/fast.log
