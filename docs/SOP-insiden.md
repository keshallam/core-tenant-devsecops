# SOP Respons Insiden — CORE Tenant

Dokumen ini menjelaskan **siapa melakukan apa** ketika sistem monitoring
(Grafana + Loki) mendeteksi kejadian keamanan atau gangguan pada CORE Tenant.

## 1. Peran

| Peran | Tugas |
|---|---|
| **Petugas jaga (on-call)** | Menerima notifikasi Discord, melakukan triase, menjalankan playbook Ansible |
| **Pengembang** | Memperbaiki akar masalah (kode/konfigurasi) dan merilis ulang lewat pipeline |
| **Penanggung jawab sistem** | Memutuskan eskalasi, komunikasi ke pengguna, menyetujui pembukaan blokir |

> Dalam proyek akademik ini, ketiga peran dijalankan oleh tim mahasiswa.

## 2. Tingkat keparahan

| Tingkat | Contoh | Target respons |
|---|---|---|
| **critical** | Akun dikunci karena login gagal berulang (`login-lockout`) | ≤ 15 menit |
| **high** | Brute force terdeteksi (`bruteforce-login`), lonjakan error 5xx (`http-5xx`) | ≤ 30 menit |
| **medium** | Pemindaian URL (`scanning-404`), rate limit sering terpicu (`rate-limit-429`) | ≤ 1 hari kerja |

## 3. Alur umum

```
Deteksi (Loki + aturan Grafana) -> Notifikasi Discord -> Triase (dashboard)
  -> Penahanan (playbook Ansible) -> Pemulihan -> Verifikasi -> Catatan pasca-insiden
```

Semua perintah dijalankan dari folder proyek (`C:\laragon\www\bpbatam`) di PowerShell.
Image alat Ansible dibangun sekali: `docker build -t core-tenant/ansible:local docker/ansible`

---

## SOP-01 — Brute force / lockout login

**Pemicu:** alert `Brute force login terdeteksi` atau `Akun dikunci karena login gagal berulang`.

1. **Triase** — buka Grafana `http://127.0.0.1:3000` → dashboard *CORE Tenant - Keamanan & Log*:
   - tabel **Top IP login gagal**: IP mana, username apa yang dicoba
   - panel **Kejadian keamanan terbaru**: apakah ada login **berhasil** dari IP yang sama setelah rangkaian gagal (indikasi akun berhasil dibobol)
2. **Penahanan** — blokir IP penyerang di Nginx (tanpa downtime):
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=<IP>"
   ```
3. **Bila ada login berhasil yang mencurigakan** — reset password akun tersebut lewat menu
   *Management User* (tercatat otomatis sebagai `mereset password user`), lalu periksa
   Activity Log akun itu (ekspor data, akses dokumen).
4. **Verifikasi** — akses dari IP tersebut menghasilkan HTTP 403; alert kembali *Normal*.
5. **Buka blokir** (setelah disetujui penanggung jawab):
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=<IP> aksi=buka"
   ```

## SOP-02 — Rilis bermasalah (lonjakan error 5xx) dan rollback

**Pemicu:** alert `Lonjakan error server (HTTP 5xx)`, biasanya setelah rilis.

1. **Triase** — Grafana Explore: `{service="core-app"} | json | level_name=~"ERROR|CRITICAL"`
   untuk melihat pesan error; cek apakah waktunya bertepatan dengan rilis terakhir.
2. **Pemulihan cepat (rollback)** — kembalikan ke image sebelum rilis terakhir:
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rollback
   ```
   Playbook otomatis memverifikasi health check Docker dan halaman login (HTTP 200).
3. **Akar masalah** — pengembang memperbaiki kode, commit, dan pipeline DevSecOps harus hijau
   sebelum rilis ulang:
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rilis
   ```
   Urutan rilis ("build once, deploy many"): `tools/ansible.ps1` menandai image yang sedang
   berjalan sebagai `core-tenant/app:rollback`, membangun image baru di Windows, lalu playbook
   `rilis` membuat backup database, men-deploy image baru, dan melakukan **rollback otomatis**
   bila uji kesehatan (HEALTHCHECK Docker + halaman login HTTP 200) gagal.

## SOP-03 — Rahasia bocor (password, APP_KEY, webhook, API key)

**Pemicu:** job *Secrets (Gitleaks)* gagal di pipeline, atau rahasia terlihat di tempat publik.

1. **Anggap rahasia sudah dikompromikan** — langsung ganti (rotasi) nilainya:
   password DB di `docker/mysql.env` + `docker/app.env`, `APP_KEY`, webhook Discord
   (hapus & buat ulang di Discord), API key LocationIQ.
2. Muat ulang kontainer: `docker compose up -d --force-recreate`.
3. Hapus rahasia dari riwayat Git (amend/rebase lalu `push --force-with-lease`) — seperti
   yang sudah dilakukan untuk AdminUserSeeder pada awal proyek.
4. Pastikan pipeline kembali hijau.

## SOP-04 — Pemindaian URL / flooding (404, 429)

1. Lihat panel **Path paling sering 404** dan IP-nya.
2. Bila terus berlanjut atau berasal dari satu IP → jalankan langkah penahanan SOP-01.
3. Rate limit Nginx (10 req/detik umum, 10 req/menit untuk `/login`) sudah membatasi dampak.

---

## SOP-05 — Alert IDS Suricata (serangan jaringan / aplikasi web)

Pemicu: alert Grafana **"IDS Suricata mendeteksi serangan jaringan"** (Discord).

1. **Triase (5 menit):** Grafana Explore → `{service="core-ids-log"} |= "\"event_type\":\"alert\"" | json`
   → catat `alert_signature`, `src_ip`, `dest_port`. Atau di terminal:
   `docker compose --profile ids exec core-ids tail -n 50 /var/log/suricata/fast.log`.
2. **Klasifikasi:**
   - `RECON` (port scan, User-Agent pemindai) → severity **sedang**.
   - `WEB` (SQLi, XSS, traversal, `.env`, web shell) → severity **tinggi**; cek log Nginx & Laravel
     apakah request mendapat respons 200 (berhasil) atau 4xx/redirect (gagal).
   - `POLICY` (login lewat HTTP) → edukasi pengguna; pastikan redirect HTTPS bekerja.
3. **Penahanan:** bila sumbernya IP luar dan berulang → blokir:
   `tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=<src_ip>"` (lihat SOP-01).
   Di Docker Desktop seluruh akses dari laptop terlihat sebagai IP gateway — jangan blokir IP gateway.
4. **Verifikasi:** ulangi query; alert berhenti bertambah.
5. **Catat** di catatan pasca-insiden (bagian 5).

## 4. Backup sebelum tindakan berisiko

```powershell
powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook backup-db
```
Berkas tersimpan di `backups/db-YYYYMMDD-HHMMSS.sql` (tidak ikut Git maupun image Docker).

## 5. Catatan pasca-insiden

Format yang diisi untuk setiap insiden:

| Butir | Isi |
|---|---|
| Waktu deteksi / waktu pulih | |
| Alert yang terpicu | |
| Dampak (data/pengguna terdampak) | |
| Tindakan yang diambil (playbook, perintah) | |
| Akar masalah | |
| Pencegahan ke depan | |

### PI-01 — Latihan: rilis merusak dashboard, lolos uji kesehatan (28 Nov 2026)

| Butir | Isi |
|---|---|
| Garis waktu (WIB) | 23:43:11 versi rusak aktif (log core-app) · 23:48:10 error 500 pertama di `/dashboard` · 23:53:28 ambang `> 4` error/5 menit terlewati · 23:54 alert Firing + notifikasi Discord · 23:56:49 core-app versi rollback siap (log core-app) |
| Waktu deteksi | ± 6 menit dari error pertama sampai notifikasi; < 1 menit dari ambang terlewati sampai notifikasi |
| Waktu pulih | 2–3 menit dari notifikasi (23:54, presisi menit) sampai layanan pulih; total insiden 8 menit 39 detik (23:48:10 → 23:56:49) |
| Alert yang terpicu | `Lonjakan error server (HTTP 5xx)`, nilai 6, severity high |
| Dampak | Halaman dashboard tidak bisa dibuka (HTTP 500); login dan data tidak terdampak; tidak ada kehilangan data |
| Tindakan | Triase di Grafana Explore → `tools\ansible.ps1 -Playbook rollback` (SOP-02) → verifikasi otomatis health check + login HTTP 200 |
| Akar masalah | Kode dengan exception di `DashboardController@index` (sengaja, latihan); uji kesehatan rilis hanya memeriksa `/login`, sehingga kerusakan di halaman lain tidak tertangkap |
| Pencegahan | (1) Tambah uji fungsional halaman penting setelah login pada playbook rilis; (2) ambang berbasis jumlah lambat untuk aplikasi internal bertrafik rendah — 4 error pertama tidak memicu alert. Rencana: alert khusus "5xx apa pun dalam 10 menit setelah rilis" |

### PI-02 — Latihan: rilis merusak halaman login, rollback otomatis (29 Nov 2026)

| Butir | Isi |
|---|---|
| Deteksi | Uji fungsional playbook `rilis` (login harus HTTP 200) gagal beberapa detik setelah deploy |
| Tindakan | Otomatis: blok `rescue` menjalankan rollback ke `core-tenant/app:rollback` lalu uji kesehatan ulang (PLAY RECAP `rescued=1`) |
| Dampak | Hanya selama jendela uji kesehatan; tanpa campur tangan manusia |
| Pelajaran | Kerusakan yang tercakup uji kesehatan dipulihkan otomatis; yang tidak tercakup (PI-01) bergantung pada monitoring |

### PI-03 — Disk host penuh, Docker read-only (28 Nov 2026, insiden nyata)

| Butir | Isi |
|---|---|
| Gejala | Rilis gagal: `metadata.db: read-only file system`; rollback otomatis tidak bisa berjalan (Ansible UNREACHABLE) |
| Deteksi | Manual (output playbook); **tidak ada alert** — monitoring hanya berbasis log aplikasi |
| Akar masalah | Ruang kosong drive C: tinggal 4,7 GB (disk virtual WSL/Docker, cache build, berkas sementara pemindaian) |
| Tindakan | Quit Docker Desktop → `wsl --shutdown` → bersihkan berkas sementara (→ 36,3 GB kosong) → jalankan Docker → `docker builder prune -f` (1,96 GB) dan `docker image prune -f`. **Tidak** memakai `volume prune` agar data database aman |
| Pencegahan | Pantau kapasitas disk host (metrik resource, mis. node-exporter/cAdvisor + alert); prune cache build berkala |

### PI-04 — Image hasil build di kontainer Ansible gagal start (28 Nov 2026, insiden nyata)

| Butir | Isi |
|---|---|
| Gejala | Rilis gagal uji kesehatan dua kali; core-app `Restarting (255)`: `Class "Illuminate\Foundation\Application" not found` |
| Tindakan | Rollback otomatis berhasil dua kali (aplikasi tetap tersedia) |
| Akar masalah | Belum terbukti. Build yang sama dari Windows menghasilkan image sehat; dugaan: perbedaan build context saat Docker CLI dijalankan dari dalam kontainer |
| Pencegahan | Build dipisah dari deploy ("build once, deploy many"): image dibangun di Windows/CI, playbook hanya men-deploy |

### PI-05 — Titik rollback gagal dibuat (29 Nov 2026, insiden nyata)

| Butir | Isi |
|---|---|
| Gejala | `docker tag <ID image> core-tenant/app:rollback` → `No such image` |
| Akar masalah | Setelah build baru, tag `:local` berpindah; image lama yang tidak bernama tidak bisa di-tag lewat ID pada image store containerd Docker Desktop |
| Dampak | Tidak ada — rilis dibatalkan sebelum deploy (fail-safe) |
| Pencegahan | Titik rollback dibuat dari tag bernama **sebelum** build, setelah memverifikasi core-app menjalankan `:local` |

### PI-06 — Berkas backup database hampir ter-commit (29 Nov 2026, insiden nyata)

| Butir | Isi |
|---|---|
| Gejala | `git add .` ikut men-stage `ansible/backups/*.sql` (isi database lengkap) |
| Deteksi | Review manual `git diff --cached --name-only` sebelum commit |
| Akar masalah | Backup awal tersimpan di `ansible/backups/` (bug path relatif, sudah diperbaiki); `.gitignore` hanya mengabaikan `/backups` di root |
| Tindakan | `git restore --staged ansible/backups`; `.gitignore` ditambah `backups/` (folder mana pun) |
| Pencegahan | Review daftar file sebelum commit; Gitleaks tidak mendeteksi dump SQL tanpa pola kredensial, jadi `.gitignore` adalah kontrol utama |

## 6. Keterbatasan lingkungan uji

- Di Docker Desktop (Windows), IP yang terlihat aplikasi adalah IP gateway jaringan Docker,
  bukan IP asli klien. Memblokir IP tersebut saat uji akan memblokir **semua** akses dari laptop.
  Pada server Linux, IP yang tercatat adalah IP klien sebenarnya.
- Notifikasi dikirim ke Discord (dibuka lewat browser); belum ada eskalasi otomatis bila
  alert tidak ditanggapi.
- Ambang alert 5xx (`> 4` dalam 5 menit) lambat untuk trafik rendah (lihat PI-01).
- Tidak ada monitoring metrik resource (CPU, memori, disk), sehingga insiden PI-03 tidak terdeteksi alert.
- IDS Suricata hanya melihat isi lalu lintas HTTP (port 80/8080). Isi HTTPS (443) terenkripsi, sehingga untuk 443 hanya metadata koneksi yang terlihat; serangan aplikasi lewat HTTPS dideteksi lewat log Nginx/Laravel dan alert Grafana lainnya.
