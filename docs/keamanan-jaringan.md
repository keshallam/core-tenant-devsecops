# Keamanan Jaringan CORE Tenant (Rubrik 3.3 — Network & Cloud Security)

Dokumen rancangan dan bukti untuk kriteria *Least Privilege, Segmentation, Network Policies,
dan Firewall Configuration*, ditambah IDS Suricata dengan ruleset buatan sendiri.

## 1. Lapisan pengamanan jaringan

```
 Perangkat lain di LAN ──X── [L1] Windows Firewall (tools/firewall.ps1): blok 80,443,3000,3306,8000,9000
                              │
 Browser di laptop ──► 127.0.0.1:443 ──[L2] port Docker hanya di 127.0.0.1, hanya 80/443
                              │
                     ┌────────▼────────┐  [L4] IDS Suricata (core-ids) membaca semua paket
                     │ core-web (Nginx)│       yang masuk/keluar core-web
                     │ [L3] rate limit, blocklist IP, TLS1.2+, HSTS, deny .env/.git
                     └────────┬────────┘
              net_app 172.20.20.0/24 (hanya web & app)
                     ┌────────▼────────┐
                     │ core-app PHP-FPM│  port 9000 TIDAK dipublikasikan
                     └────────┬────────┘
              net_data 172.20.30.0/24  internal: true (tanpa internet)
                     ┌────────▼────────┐
                     │ core-db MySQL   │  port 3306 TIDAK dipublikasikan
                     └─────────────────┘
```

| Lapisan | Kontrol | Konfigurasi |
|---|---|---|
| L1 Firewall host | Windows Defender Firewall: blok koneksi masuk dari jaringan ke port aplikasi & layanan internal | `tools/firewall.ps1` |
| L2 Firewall Docker | Hanya 80/443 dipublikasikan, dan hanya di 127.0.0.1 | `compose.yaml` (`ports`) |
| L2 Segmentasi | 3 jaringan; `net_data` internal | `compose.yaml` (`networks`) |
| L3 Kebijakan aplikasi | Rate limit 10 r/s & login 10 r/mnt (429), blocklist IP (Ansible), TLS 1.2/1.3, HSTS, redirect 80→443, `deny` berkas tersembunyi | `docker/nginx/default.conf` |
| L4 Deteksi | IDS Suricata, 11 aturan buatan sendiri, alert ke Grafana/Discord | `docker/suricata/` |
| Least privilege | non-root (www-data, 101), `cap_drop: ALL`, `no-new-privileges`, `read_only`, `mem_limit` | `docker/Dockerfile`, `compose.yaml` |

## 2. Kenapa port 9000 ditutup, dan bagaimana caranya

**Kenapa:** port 9000 adalah PHP-FPM (protokol FastCGI). FastCGI **tidak punya autentikasi**:
siapa pun yang bisa mengirim paket FastCGI ke port ini dapat menyuruh PHP-FPM mengeksekusi
berkas PHP dengan parameter pilihannya (misalnya mengatur `PHP_VALUE auto_prepend_file`),
yang dapat berujung pada eksekusi kode jarak jauh (RCE). Satu-satunya pihak yang boleh bicara
dengan PHP-FPM adalah Nginx (core-web). Ancaman terkait: #36 (Threat Dragon/laporan).

**Bagaimana (berlapis):**
1. Tidak ada `ports:` untuk `core-app` di `compose.yaml` → Docker tidak membuat aturan NAT/forward
   dari host ke 9000 (aturan firewall Docker). Bukti: `docker port core-tenant-core-app-1` kosong.
2. `core-app` hanya terhubung ke `net_app` (bersama core-web) dan `net_data` (bersama core-db).
   Kontainer lain di `net_front` tidak punya rute ke 172.20.20.20:9000.
3. Windows Firewall memblokir koneksi masuk TCP 9000 dari jaringan (`tools/firewall.ps1`).
4. Suricata memberi alert bila ada yang mencoba port 9000/3306/22 lewat core-web (SID 9000002).

Port 3306 (MySQL) ditutup dengan cara yang sama, ditambah `net_data` bersifat `internal`.

## 3. Rancangan IDS Suricata

- **Posisi sensor:** `network_mode: service:core-web` — Suricata berbagi network namespace dengan
  core-web, sehingga melihat semua paket di antarmuka core-web (TB1 klien→web, TB2 web→app)
  tanpa mengubah kontainer aplikasi.
- **Mode:** IDS pasif (`--pcap=any`), hanya kapabilitas `NET_ADMIN`, `NET_RAW`, `SYS_NICE`.
- **Ruleset:** hanya aturan buatan sendiri (`docker/suricata/core-tenant.rules`), SID 9000001+.
- **Keluaran:** `fast.log` (ringkas) dan EVE JSON (eve.json) → kontainer `core-ids-log` → stdout → Grafana Alloy → Loki →
  alert Grafana "IDS Suricata mendeteksi serangan jaringan" → Discord (SOP-05).
- **Profil `ids`:** tidak ikut berjalan di pipeline CI; dinyalakan dengan
  `docker compose --profile ids up -d core-ids core-ids-log`.

| SID | Kategori | Mendeteksi | Ancaman | Cara uji (`tools/uji-ids.ps1`) |
|---|---|---|---|---|
| 9000001 | RECON | Port scan: ≥15 SYN ke port tak dilayani dalam 10 dtk | #32, #36 | nmap dari kontainer penyerang |
| 9000002 | RECON | Probe ke port internal 22/3306/9000 lewat core-web | #36, #37 | nmap `-p 3306,9000` |
| 9000003 | RECON | User-Agent alat pemindai (sqlmap, nikto, nmap, …) | #12 | `curl -A sqlmap` |
| 9000010 | WEB | SQL injection `UNION SELECT` | #12, #27 | URL berisi UNION SELECT |
| 9000011 | WEB | SQL injection tautologi `' OR 1=1` | #12, #27 | URL berisi `' or 1=1` |
| 9000012 | WEB | XSS (`<script`, `onerror=`, `javascript:`) | #12 | URL berisi `<script>` |
| 9000013 | WEB | Path traversal / LFI (`../`, `/etc/passwd`) | #29 | `curl --path-as-is /../../etc/passwd` |
| 9000014 | WEB | Akses berkas sensitif (`.env`, `.git/`, composer, log) | #20, #37 | `/.env` |
| 9000015 | WEB | Web shell (`.php?cmd=`) | #15 | `/storage/shell.php?cmd=whoami` |
| 9000020 | POLICY | Form login dikirim lewat HTTP tanpa TLS | #31 | `POST http://localhost/login` |
| 9000021 | DOS | >100 request HTTP/10 dtk dari satu sumber | #32 | 120 request beruntun |

Semua aturan sudah divalidasi sintaksnya (`suricata -T`) dan diuji dengan rekaman lalu lintas
(pcap) berisi pola serangan di atas: ke-11 aturan menghasilkan alert, threshold membatasi alert
port scan/banjir request menjadi satu per sumber per 10 detik.

## 4. Bukti yang dikumpulkan

| No | Bukti | Cara |
|---|---|---|
| 89 | (Opsional, sebelum) aplikasi bisa dibuka dari HP di Wi-Fi yang sama | `https://<IP-laptop>` sebelum perubahan |
| 90 | Aturan Windows Firewall terpasang | `tools\firewall.ps1` (Admin) |
| 91 | Port hanya di 127.0.0.1 | `docker compose ps` / `docker port core-tenant-core-web-1` |
| 92 | (Opsional, sesudah) HP tidak bisa membuka aplikasi | `https://<IP-laptop>` setelah perubahan |
| 93 | Suricata berjalan & memuat 11 aturan | `docker compose --profile ids logs core-ids` |
| 94 | Hasil uji serangan + port scan + segmentasi | `tools\uji-ids.ps1` |
| 95 | Alert Suricata di Loki | Explore `{service="core-ids-log"} |= "\"event_type\":\"alert\"" | json` |
| 96 | Alert Grafana Firing + notifikasi Discord | Alerting → rule IDS |

## 5. Keterbatasan

- Isi HTTPS (443) terenkripsi: aturan aplikasi web hanya bekerja pada HTTP (80/8080); untuk 443
  hanya metadata koneksi yang terlihat. Serangan lewat HTTPS dideteksi oleh log Nginx/Laravel
  dan alert Grafana lainnya (brute force, 404, 429, 5xx).
- Sensor hanya melihat lalu lintas yang melewati core-web, tidak lalu lintas core-app ↔ core-db.
- Di Docker Desktop semua akses dari laptop terlihat dari IP gateway (172.20.10.1).
- Mode IDS (deteksi), bukan IPS (pemblokiran otomatis); pemblokiran dilakukan lewat SOP-05 + Ansible.
- Load balancing tidak diterapkan (satu replika core-app); dapat ditambahkan dengan `upstream` Nginx.
