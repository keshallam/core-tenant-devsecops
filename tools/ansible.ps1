<#
  Menjalankan playbook Ansible respons insiden CORE Tenant di dalam kontainer.

  Contoh:
    powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook backup-db
    powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=172.20.10.1"
    powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=172.20.10.1 aksi=buka"
    powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rilis
    powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rollback
#>
param(
    [Parameter(Mandatory = $true)][ValidateSet("backup-db", "blokir-ip", "rilis", "rollback")][string]$Playbook,
    [string]$Vars = ""
)

# Rilis: image dibangun di Windows dulu (build once, deploy many), lalu
# playbook hanya men-deploy image tersebut dengan pengaman rollback otomatis.
if ($Playbook -eq "rilis") {
    # 1) Titik rollback dibuat SEBELUM build, dari tag :local selagi tag itu
    #    masih menunjuk image yang sedang berjalan. Image tanpa nama tidak bisa
    #    di-tag lewat ID (image store containerd -> "No such image"), jadi
    #    rollback selalu diambil dari image yang masih bernama.
    Write-Host "== Simpan image yang sedang berjalan sebagai titik rollback ==" -ForegroundColor Cyan
    $imgBerjalan = docker inspect --format "{{.Image}}" core-tenant-core-app-1
    $imgLocal    = docker image inspect --format "{{.Id}}" core-tenant/app:local
    if ($imgBerjalan -ne $imgLocal) {
        Write-Host "core-app tidak menjalankan core-tenant/app:local (berjalan: $imgBerjalan, local: $imgLocal)." -ForegroundColor Red
        Write-Host "Titik rollback tidak bisa dipastikan - rilis dibatalkan." -ForegroundColor Red
        exit 1
    }
    docker tag core-tenant/app:local core-tenant/app:rollback
    if ($LASTEXITCODE -ne 0) { Write-Host "Gagal membuat titik rollback - rilis dibatalkan." -ForegroundColor Red; exit 1 }
    Write-Host "core-tenant/app:rollback -> $imgLocal"

    # 2) Build image baru di Windows
    Write-Host "== Build image core-app (Windows) ==" -ForegroundColor Cyan
    docker compose build core-app
    if ($LASTEXITCODE -ne 0) { Write-Host "Build gagal - rilis dibatalkan." -ForegroundColor Red; exit 1 }
}

$args_ = @("ansible/$Playbook.yml")
if ($Vars) { $args_ += @("-e", $Vars) }

docker run --rm `
    -v /var/run/docker.sock:/var/run/docker.sock `
    -v "${PWD}:/project" `
    -w /project `
    core-tenant/ansible:local @args_
exit $LASTEXITCODE
